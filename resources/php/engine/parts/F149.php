<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F149 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$t0 = __loadF64($l1 + 2520);
$t1 = __loadI328U((($l1 + 2532) & 0xFFFFFFFF));
$t2 = F944::run($t0, $t1);
$l2 = $t2;
$t3 = __loadF64($l1 + 2536);
$t4 = __loadI328U((($l1 + 2548) & 0xFFFFFFFF));
$t5 = F944::run($t3, $t4);
$l3 = $t5;
$t6 = __loadF64($l1 + 2552);
$t7 = __loadI328U((($l1 + 2564) & 0xFFFFFFFF));
$t8 = F944::run($t6, $t7);
$l4 = $t8;
$t9 = __loadF64($l1 + 2568);
$t10 = __loadI328U((($l1 + 2580) & 0xFFFFFFFF));
$t11 = F944::run($t9, $t10);
__storeF64($l0 + 24, $t11);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l2);
}
}
