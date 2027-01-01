<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2211 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
__fill($__bloodpdfEngineM, ($l5 + 440) & 0xFFFFFFFF, 0, 97);
__fill($__bloodpdfEngineM, ($l5 + 280) & 0xFFFFFFFF, 0, 129);
$t0 = __loadI64($l1 + 104);
$l7 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l1 + 96);
__copy($__bloodpdfEngineM, $l5, ($t2 + $l6) & 0xFFFFFFFF, 80);
$l7 = __add64($l7, -1);
$l6 = ($l6 + 80) & 0xFFFFFFFF;
F2073::run($l5);
F916::run(($l5 + 280) & 0xFFFFFFFF, $l5);
continue 1;
}
} while (false);
$l6 = 0;
do {
$t3 = __loadI328U($l4 + 462);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$l6 = ($l5 + 112) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l6, $l1, 168);
F725::run($l6);
$l6 = 1;
} while (false);
__storeI328($l5 + 104, $l6);
$t5 = __loadI64($l1 + 120);
__storeI64($l5 + 80, $t5);
$t6 = __loadI64($l1 + 128);
__storeI64($l5 + 88, $t6);
$t7 = __loadI64($l1 + 136);
__storeI64($l5 + 96, $t7);
F2255::run(($l5 + 80) & 0xFFFFFFFF);
F440::run(($l0 + 464) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l0 + 1216) & 0xFFFFFFFF, 0, 1024);
__fill($__bloodpdfEngineM, ($l0 + 2296) & 0xFFFFFFFF, 0, 48);
$t8 = F295::run(64, 4, 1528626341);
$l6 = ($t8 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l6, 255, 256);
__storeI64($l0 + 2360, 64);
__storeI64($l0 + 2352, 64);
__storeI32($l0 + 2348, 0);
__storeI32($l0 + 2344, $l6);
__storeI64($l0 + 2240, 0);
__storeI64($l0 + 2248, 0);
__storeI64($l0 + 2256, 0);
__storeI328($l0 + 2264, 0);
__fill($__bloodpdfEngineM, ($l0 + 2368) & 0xFFFFFFFF, 0, 432);
__copy($__bloodpdfEngineM, ($l0 + 776) & 0xFFFFFFFF, ($l5 + 280) & 0xFFFFFFFF, 264);
__storeI64($l0 + 2832, 4294967295);
__copy($__bloodpdfEngineM, $l0, $l4, 464);
__copy($__bloodpdfEngineM, ($l0 + 1040) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, 176);
__storeF64($l0 + 2824, $l3);
__storeF64($l0 + 2816, $l2);
__storeI64($l0 + 2808, 4624971637328130867);
__storeI64($l0 + 2800, 4622945017495814144);
$t9 = __loadI64($l5 + 96);
__storeI64($l0 + 2288, $t9);
$t10 = __loadI64($l5 + 88);
__storeI64($l0 + 2280, $t10);
$t11 = __loadI64($l5 + 80);
__storeI64($l0 + 2272, $t11);
$__bloodpdfEngineG0 = ($l5 + 544) & 0xFFFFFFFF;
}
}
