<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1440 {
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
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = F2459::run($t0, $l2);
$l3 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = F2459::run($t2, $l2);
$l4 = $t3;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F2459::run($t4, $l2);
$l5 = $t5;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = F2459::run($t6, $l2);
$l6 = $t7;
$t8 = __loadF32($l1 + 32);
$t9 = F2459::run($t8, $l2);
$l7 = $t9;
$t10 = __loadF32($l1 + 36);
$t11 = F2459::run($t10, $l2);
$l8 = $t11;
$t12 = __loadF32($l1 + 40);
$l9 = $t12;
$t13 = __loadF32($l1 + 44);
$l10 = $t13;
__storeI64($l0 + 48, 0);
$t14 = F2459::run($l9, $l2);
__storeF32($l0 + 40, __f32($t14));
__storeF32($l0 + 36, __f32($l8));
__storeF32($l0 + 32, __f32($l7));
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
__storeI64($l0 + 56, 0);
$t15 = F2459::run($l10, $l2);
__storeF32($l0 + 44, __f32($t15));
}
}
