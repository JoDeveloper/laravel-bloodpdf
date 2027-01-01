<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1408 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$t0 = __loadF64($l1);
$t1 = F2457::run($t0, $l2);
$l3 = $t1;
$t2 = __loadF64($l1 + 8);
$t3 = F2457::run($t2, $l2);
$l4 = $t3;
$t4 = __loadF64($l1 + 16);
$t5 = F2457::run($t4, $l2);
$l5 = $t5;
$t6 = __loadF64($l1 + 24);
$t7 = F2457::run($t6, $l2);
$l6 = $t7;
$t8 = __loadF32($l1 + 32);
$t9 = F2457::run($t8, $l2);
$l7 = $t9;
$t10 = __loadF32($l1 + 36);
$t11 = F2457::run($t10, $l2);
$l8 = $t11;
$t12 = __loadF32($l1 + 40);
$l9 = $t12;
$t13 = __loadF32($l1 + 44);
$l10 = $t13;
__storeI64($l0 + 48, 0);
$t14 = F2457::run($l9, $l2);
__storeF32($l0 + 40, __f32($t14));
__storeF32($l0 + 36, __f32($l8));
__storeF32($l0 + 32, __f32($l7));
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
__storeI64($l0 + 56, 0);
$t15 = F2457::run($l10, $l2);
__storeF32($l0 + 44, __f32($t15));
}
}
