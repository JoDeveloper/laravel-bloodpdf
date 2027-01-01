<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F391 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64($l0 + 32);
$l7 = __add64($t0, 1);
$t1 = __loadI32($l0 + 24);
$l8 = ($t1 + 648) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l7, -1);
$t2 = ($l7 === 0);
if ($t2) { break 2; }
$t3 = __loadI64($l8);
$l9 = $t3;
$l8 = ($l8 + 920) & 0xFFFFFFFF;
$t4 = ($l9 === 0);
if ($t4) { continue 1; }
break;
}
do {
do {
$t5 = F392::run($l1, 1248000);
$l7 = $t5;
$t6 = (($l7 & 255) !== 1);
if ($t6) { break 1; }
$l8 = ((__shru64($l7, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = __loadI32($l1 + 272);
$l8 = $t7;
} while (false);
$t8 = !__ltu64($l8, $l5);
if ($t8) { break 1; }
$t9 = __loadI32((($l4 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = !__ltu64($l8, $l3);
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l2 + (__mul32($l8, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 24) & 0xFFFFFFFF);
F75::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 3128, 953767719);
$t11 = __loadI64($l6 + 16);
$l7 = $t11;
$t12 = __loadI32($l6 + 8);
$l8 = $t12;
__copy($__bloodpdfEngineM, $l8, ($l6 + 24) & 0xFFFFFFFF, 3128);
$t13 = __loadI32($l0 + 144);
$t14 = __loadI64($l0 + 152);
$t15 = __loadI64($l0 + 160);
F393::run($t13, $t14, $t15);
__storeI64($l0 + 160, $l7);
__storeI64($l0 + 152, 1);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3152) & 0xFFFFFFFF;
}
}
