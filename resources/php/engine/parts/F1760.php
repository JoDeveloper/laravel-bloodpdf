<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1760 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI328U($l2 + 3);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
F138::run(($l3 + 56) & 0xFFFFFFFF, 0, 0, 0, 56, 5, 0, 352127145);
$t2 = __loadI64($l3 + 72);
$l4 = $t2;
$t3 = __loadI32($l3 + 56);
$l5 = $t3;
__storeI328($l5, 0);
$l6 = ($l1 + 24) & 0xFFFFFFFF;
$t4 = __loadF64($l1);
$l7 = $t4;
$t5 = __loadF64($l1 + 8);
$l8 = $t5;
$l9 = 56;
$l1 = $l5;
$l10 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeF64($l1 + 16, $l8);
__storeF64($l1 + 8, $l7);
$t6 = ($l10 === 4);
if ($t6) { break 2; }
$t7 = __loadF64((($l6 + 4294967288) & 0xFFFFFFFF));
$l7 = $t7;
$t8 = __loadF64($l6);
$l8 = $t8;
do {
$t9 = __ltu64($l10, $l4);
if ($t9) { break 1; }
F68::run(($l3 + 40) & 0xFFFFFFFF, $l5, $l10, $l4, 56, 352127145);
$t10 = __loadI32($l3 + 40);
$l5 = $t10;
$t11 = __loadI64($l3 + 48);
$l4 = $t11;
} while (false);
$l1 = ($l10 & 0xFFFFFFFF);
__storeI328((($l5 + $l9) & 0xFFFFFFFF), 1);
$l10 = __add64($l10, 1);
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l1 = ($l5 + (__mul32($l1, 56))) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t12 = __ltu64(4, $l4);
if ($t12) { break 1; }
F68::run(($l3 + 24) & 0xFFFFFFFF, $l5, 4, $l4, 56, 352127145);
$t13 = __loadI32($l3 + 24);
$l5 = $t13;
$t14 = __loadI64($l3 + 32);
$l4 = $t14;
} while (false);
__storeI328((($l5 + 224) & 0xFFFFFFFF), 3);
$t15 = __loadI32($l0);
$l6 = $t15;
$t16 = __loadI32($l2);
$l1 = $t16;
do {
$t17 = __loadI64($l0 + 8);
$l10 = $t17;
$t18 = __loadI64($l0 + 16);
$l11 = $t18;
$t19 = __ltu64($l10, $l11);
if ($t19) { break 1; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l10, $l11, 584, 352127145);
$t20 = __loadI32($l3 + 8);
$l6 = $t20;
$t21 = __loadI64($l3 + 16);
$l11 = $t21;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l6);
} while (false);
__storeI64($l0 + 8, __add64($l10, 1));
$l6 = ($l6 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l6 + 560, 4607182418800017408);
__storeI64($l6 + 552, 4607182418800017408);
__storeI64($l6 + 544, 0);
__storeI64($l6 + 536, 4607182418800017408);
__storeI64($l6 + 512, 0);
__storeI64($l6 + 504, $l4);
__storeI64($l6 + 496, 5);
__storeI32($l6 + 492, 0);
__storeI32($l6 + 488, $l5);
__storeI328($l6 + 408, 0);
__storeI328($l6 + 328, 0);
__storeI328($l6 + 168, 0);
__storeI328($l6 + 8, 0);
__storeI328($l6, 22);
__storeI64($l6 + 520, 0);
__storeI64($l6 + 528, 0);
__storeI64($l6 + 573, 0);
__storeI32($l6 + 569, $l1);
__storeI328($l6 + 568, 1);
__storeI328($l6 + 581, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
