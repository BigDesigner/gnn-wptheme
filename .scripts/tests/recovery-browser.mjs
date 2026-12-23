import assert from 'node:assert/strict';

/** Leaving a stopped demo installation, catalogue addresses and skip-link focus over real requests. */
export async function testRecoveryBrowser({browser,server,php}) {
 const tests=[];
 const record=async(name,fn)=>{try{await fn();tests.push({name,pass:true});}catch(error){tests.push({name,pass:false,detail:String(error.stack||error)});console.log('FAILED:',name,String(error));}};
 const base=server.serverUrl;
 const context=await browser.newContext({viewport:{width:1280,height:900}});
 await context.route('**/*',route=>route.request().url().startsWith(base)?route.continue():route.abort());
 const page=await context.newPage();
 const visitor=async url=>{const response=await fetch(base+url,{redirect:'manual'});await response.arrayBuffer();return response;};

 await php("require_once ABSPATH.'wp-admin/includes/plugin.php'; activate_plugin('gnn-content/gnn-content.php');",true);
 const saved=await php(`echo wp_json_encode(array('structure'=>get_option('permalink_structure'),'options'=>get_option('gnn_options')));`);
 await php(`update_option('permalink_structure','/%postname%/');
  if(!term_exists('qa-kilimler','gnn_product_category')) wp_insert_term('QA Kilimler','gnn_product_category',array('slug'=>'qa-kilimler'));
  if(!get_page_by_path('qa-focus')) wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>'QA focus','post_name'=>'qa-focus','post_content'=>'<p><a href="#qa-end">Jump</a></p><div style="height:2000px"></div><h2 id="qa-end">End</h2><p><a href="/after-end">After</a></p>'));`);
 await php('$GLOBALS["wp_rewrite"]->init(); flush_rewrite_rules(false);');
 await record('Catalogue category has its own address next to WooCommerce',async()=>{
  assert.equal((await visitor('/catalog-category/qa-kilimler/')).status,200);
  const old=await visitor('/product-category/qa-kilimler/');
  assert.equal(old.status,301);
  assert.match(old.headers.get('location'),/\/catalog-category\/qa-kilimler\/$/);
  assert.equal((await visitor('/product-category/qa-missing/')).status,404);
 });

 const smooth=value=>php(`$o=(array)get_option('gnn_options',array()); $o['smooth_scroll']=${value}; remove_all_filters('sanitize_option_gnn_options'); update_option('gnn_options',$o);`);
 await smooth(1);
 await record('Skip link moves focus into the content with smooth scroll',async()=>{
  await page.goto(base+'/qa-focus/');
  await page.keyboard.press('Tab');
  assert.equal(await page.evaluate(()=>document.activeElement.classList.contains('skip-link')),true);
  await page.keyboard.press('Enter');
  await page.keyboard.press('Tab');
  assert.equal(await page.evaluate(()=>!!document.activeElement.closest('#primary')),true);
  assert.equal(await page.evaluate(()=>document.getElementById('primary').hasAttribute('tabindex')),false);
 });
 await record('In-page links scroll to and focus their target',async()=>{
  await page.goto(base+'/qa-focus/');
  await page.locator('a[href="#qa-end"]').focus();
  await page.keyboard.press('Enter');
  await page.waitForFunction(()=>{const r=document.getElementById('qa-end').getBoundingClientRect();return r.top>=0&&r.top<innerHeight;});
  await page.keyboard.press('Tab');
  assert.equal(await page.evaluate(()=>document.activeElement.getAttribute('href')),'/after-end');
 });

 // An installation stopped by a missing package file and an inactive companion plugin.
 await php("wp_set_password('gnn-qa-local-only',1);");
 await page.goto(base+'/wp-login.php');
 if(await page.locator('#user_login').count()){
  await page.fill('#user_login','admin');await page.fill('#user_pass','gnn-qa-local-only');
  await Promise.all([page.waitForURL(/wp-admin/),page.click('#wp-submit')]);
 }
 const active=await php("echo wp_json_encode(get_option('active_plugins'));");
 try {
  await php(`$t='package-'.str_repeat('a',32);
   update_option('gnn_'.$t,array('owner'=>1,'site'=>home_url('/'),'file'=>'/tmp/gnn-qa-missing','hash'=>'x','title'=>'QA','created'=>time()),false);
   update_option('gnn_wipe_job',array('id'=>'qa-stopped','kind'=>'demo','owner'=>1,'site'=>home_url('/'),'profile'=>$t,'phase'=>'import','done'=>5,'started'=>time(),'stack'=>array(),'tables'=>array(),'theme'=>get_stylesheet(),'template'=>get_template(),'protected_post_ids'=>array(),'package_hash'=>'x'),false);
   update_option('active_plugins',array_values(array_diff(get_option('active_plugins'),array('gnn-content/gnn-content.php'))));`);
  const wizard=page.locator('#gnn-tab-setup');
  await record('A stopped installation lets the administrator activate GNN Content',async()=>{
   assert.equal((await visitor('/')).status,503);
   await page.goto(base+'/wp-admin/admin.php?page=gnn-panel#gnn-tab-setup',{waitUntil:'domcontentloaded'});
   await wizard.locator('.gnn-plugin-action[data-plugin="gnn-content"]').click();
   await wizard.locator('.gnn-plugin-action[data-plugin="gnn-content"]').waitFor({state:'detached'});
   assert.match(await php("echo wp_json_encode(get_option('active_plugins'));"),/gnn-content/);
  });
  await record('Continuing without the package file explains the next step',async()=>{
   await wizard.locator('.gnn-demo-resume').click();
   // The panel follows the site language.
   await page.waitForFunction(()=>/no longer on the server|artık sunucuda değil/.test(document.querySelector('#gnn-tab-setup .gnn-demo-status').textContent));
   assert.equal(await wizard.locator('.gnn-demo-abort').isEnabled(),true);
  });
  await record('Cancelling the installation opens the site again',async()=>{
   await Promise.all([page.waitForURL(/path=ready/),wizard.locator('.gnn-demo-abort').click()]);
   assert.equal(await php("echo get_option('gnn_wipe_job') ? 'yes' : 'no';"),'no');
   assert.notEqual((await visitor('/')).status,503);
   assert.equal((await context.request.get(base+'/wp-admin/plugins.php',{maxRedirects:0})).status(),200);
  });
 } finally {
  await php(`delete_option('gnn_wipe_job'); update_option('active_plugins',json_decode(${JSON.stringify(active)},true));`);
  await php(`$s=json_decode(base64_decode(${JSON.stringify(Buffer.from(saved).toString('base64'))}),true);
   update_option('permalink_structure',$s['structure']); remove_all_filters('sanitize_option_gnn_options'); update_option('gnn_options',$s['options'] ?: array());`);
  await php('$GLOBALS["wp_rewrite"]->init(); flush_rewrite_rules(false);');
  await context.close();
 }
 return tests;
}
