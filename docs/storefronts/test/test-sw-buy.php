<?php
define('ABSPATH','/'); define('MINUTE_IN_SECONDS',60);
$GLOBALS['sc']=[]; $GLOBALS['body']='';
function add_shortcode($n,$f){$GLOBALS['sc'][$n]=$f;} function add_action(){}
function get_option($k,$d=''){return 'https://x.test/catalogue.json';}
function wp_http_validate_url($u){return (bool)preg_match('#^https://#',$u);}
function get_transient(){return false;} function set_transient(){}
function wp_remote_get($u){return 1;} function is_wp_error($r){return false;}
function wp_remote_retrieve_response_code(){return 200;} function wp_remote_retrieve_body(){return $GLOBALS['body'];}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES);} function esc_attr($s){return htmlspecialchars($s,ENT_QUOTES);}
function esc_url($s){return htmlspecialchars($s,ENT_QUOTES);} function esc_html__($s){return $s;}
function shortcode_atts($d,$a){return array_merge($d,(array)$a);}
function wp_parse_url($u){return parse_url($u);}
$src=str_replace('array(/* __CHECKOUT_HOSTS__ */)',"array('buy.stripe.test','leanpub.test')",file_get_contents(__DIR__.'/../../../site/embed/wordpress/sw-buy/0.1.0/sw-buy.php'));
file_put_contents(sys_get_temp_dir().'/swb.php',$src);
require sys_get_temp_dir().'/swb.php';
$GLOBALS['body']=json_encode(['products'=>[['id'=>'book-onhna-ebook','title'=>'One Human, <Nine> Agents','channels'=>[
 ['channel'=>'stripe','status'=>'test','checkout_url'=>'https://buy.stripe.test/x','label'=>'Buy with Stripe','price_display'=>null],
 ['channel'=>'leanpub','status'=>'live','checkout_url'=>'https://leanpub.test/b','label'=>'Leanpub','price_display'=>'GBP 10'],
 ['channel'=>'paypal','status'=>'test-pending','checkout_url'=>'https://p.test','label'=>'PayPal'],
 ['channel'=>'other','status'=>'test','checkout_url'=>'https://evil.test/x','label'=>'Other'],['channel'=>'http','status'=>'test','checkout_url'=>'http://buy.stripe.test/x','label'=>'Plain'],['channel'=>'evil','status'=>'test','checkout_url'=>'javascript:alert(1)','label'=>'x']]]]]);
$f=$GLOBALS['sc']['sw_buy'];
$a=$f(['product'=>'book-onhna-ebook']); echo $a,"\n";
assert(str_contains($a,'Buy with Stripe [test]')); assert(!str_contains($a,'()')); assert(str_contains($a,'Leanpub (GBP 10)'));
assert(!str_contains($a,'PayPal')); assert(!str_contains($a,'javascript')); assert(str_contains($a,'&lt;Nine&gt;')); assert(!str_contains($a,'evil.test')); assert(!str_contains($a,'Plain'));
assert($f(['product'=>'nope'])===''); assert(!str_contains($f(['product'=>'book-onhna-ebook','channel'=>'stripe']),'Leanpub'));
$GLOBALS['body']='not json'; assert(str_contains($f(['product'=>'book-onhna-ebook']),'not available'));
echo "ALL OK\n";
