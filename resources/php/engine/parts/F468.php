<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F468 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
__fill($__bloodpdfEngineM, ($l5 + 232) & 0xFFFFFFFF, 0, 328);
$l7 = ($l5 + 360) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 104);
$l8 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l8 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l1 + 96);
$l9 = ($t2 + $l6) & 0xFFFFFFFF;
$t3 = __loadI64($l9);
__storeI64($l5 + 80, $t3);
$t4 = __loadI64($l9 + 8);
__storeI64($l5 + 88, $t4);
$t5 = __loadI64($l9 + 16);
$l10 = $t5;
__storeI64($l5 + 96, $l10);
do {
do {
$t6 = ($l10 > 0);
if ($t6) { break 1; }
$t7 = ($l10 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l5 + 80) & 0xFFFFFFFF);
$t8 = __loadI64($l5 + 96);
$l10 = $t8;
} while (false);
__copy($__bloodpdfEngineM, $l5, $l9, 80);
F686::run($l5);
$t9 = __loadI32($l5 + 80);
$t10 = __loadI32($l5 + 84);
$t11 = __loadI64($l5 + 88);
F1174::run($l7, $t9, $t10, $t11, $l10, $l5);
$l8 = __add64($l8, -1);
$l6 = ($l6 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
do {
$t12 = __loadI328U($l4 + 462);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$l9 = ($l5 + 112) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l9, $l1, 120);
F472::run($l9);
$l9 = 1;
} while (false);
__storeI328($l5 + 104, $l9);
F406::run(($l0 + 792) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l0 + 1232) & 0xFFFFFFFF, 0, 1072);
$t14 = F720::run(64, 4, 1528626341);
$l9 = ($t14 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l9, 255, 256);
__storeI64($l0 + 2320, 64);
__storeI64($l0 + 2312, 64);
__storeI32($l0 + 2304, $l9);
__fill($__bloodpdfEngineM, ($l0 + 2328) & 0xFFFFFFFF, 0, 432);
__copy($__bloodpdfEngineM, ($l0 + 464) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 328);
__copy($__bloodpdfEngineM, $l0, $l4, 464);
__copy($__bloodpdfEngineM, ($l0 + 1104) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, 128);
__storeF64($l0 + 2784, $l3);
__storeF64($l0 + 2776, $l2);
__storeI64($l0 + 2768, 4624971637328130867);
__storeI64($l0 + 2760, 4622945017495814144);
$__bloodpdfEngineG0 = ($l5 + 560) & 0xFFFFFFFF;
}
}
