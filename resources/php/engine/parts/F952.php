<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F952 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0.0;
$l40 = ($__bloodpdfEngineG0 - 2704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
$l41 = 0;
namespace\__zero24($l40 + 2056);
namespace\__storeI64($l40 + 2048, 0);
$l42 = $l25 & 1;
$l43 = $l24 & 1;
$l44 = $l22 & 1;
$l45 = $l21 & 1;
$l46 = (namespace\__loadI32($l3));
$l47 = (namespace\__loadI64($l3 + 8));
$l48 = ($l40 + 304) & 0xFFFFFFFF;
$l49 = ($l40 + 800) & 0xFFFFFFFF;
$l50 = ($l40 + 872) & 0xFFFFFFFF;
$l51 = ($l40 + 856) & 0xFFFFFFFF;
$l52 = ($l40 + 840) & 0xFFFFFFFF;
$l53 = ($l40 + 824) & 0xFFFFFFFF;
$l54 = ($l40 + 608) & 0xFFFFFFFF;
$l55 = ($l40 + 488) & 0xFFFFFFFF;
$l56 = ($l40 + 656) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 !== $l47))) { goto B61; }
$l57 = 0;
goto B58;
B61:
$l58 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l59 = ($l46 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l59 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = (\is_int($v64 = $t3 + 1) ? $v64 : namespace\__add64($t3, 1));
$l61 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l57 = ($l61 + 28) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
if (((((int)(($l60 === 0))) === 0))) { goto B76; }
$l41 = $l58;
continue 2;
B76:
if (($addr = $l59) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l61) & 0xFFFFFFFF;
$l61 = $l57;
if (($addr = $l62) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) < 2))) { continue 1; }
break;
}
break;
}
$l57 = (int)((($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)));
B58:
$l62 = (int)(($l5 === 0));
if ((($l62 === 0))) { goto B101; }
$l63 = 0.0;
goto B100;
B101:
$l61 = $l4;
if (((($l22 & 1) === 0))) { goto B109; }
$l60 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((($l7 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B98; }
if ((!(($l60 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B99; }
$l61 = ($l4 + (((($l60 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
B109:
$l63 = (namespace\__loadF64($l61));
B100:
if ((((namespace\__loadI328U($l3 + 37)) !== 1))) { goto B122; }
$l61 = 0;
$l60 = 0;
if ((($l47 === 0))) { goto B128; }
namespace\f78(($l40 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 8));
$l60 = (namespace\__loadI64($l40 + 24));
B128:
namespace\__store24($l40 + 2680, $l60, 0, $l61);
$l61 = ($l46 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== 0))) { goto B144; }
$t19 = namespace\__loadI32($l3);
$t20 = namespace\__loadI64($l3 + 8);
$t21 = namespace\__loadI64($l3 + 16);
F1158::run($t19, $t20, $t21);
namespace\__zero24($l3);
namespace\__storeI64($l40 + 1352, 0);
namespace\__storeF64($l40 + 1344, $l34);
namespace\__storeI64($l40 + 1336, 0);
namespace\__storeF64($l40 + 1328, $l63);
$t22 = namespace\__loadI328U($l3 + 36);
$t23 = namespace\__loadI32($l3 + 32);
F146::run($l0, $t22, ($l40 + 1328) & 0xFFFFFFFF, $t23, 0, 0, 0, ($l40 + 2680) & 0xFFFFFFFF);
goto B97;
B144:
$l57 = 0;
$l62 = (namespace\__loadI32($l61));
if ((($l62 === 4294967295))) { goto B164; }
$t26 = namespace\__loadI64($l1 + 2432);
if ((!(($l62 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B164; }
$l57 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B164:
namespace\__zero24($l40 + 1096);
namespace\__storeI64($l40 + 1384, 0);
namespace\__storeF64($l40 + 1376, $l34);
namespace\__storeI64($l40 + 1368, 0);
namespace\__storeF64($l40 + 1360, $l63);
F146::run(($l40 + 992) & 0xFFFFFFFF, 10, ($l40 + 1360) & 0xFFFFFFFF, $l57, 0, 0, 0, ($l40 + 1096) & 0xFFFFFFFF);
$l47 = (\is_int($v64 = $l47 + -1) ? $v64 : namespace\__add64($l47, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
namespace\f114(($l40 + 2680) & 0xFFFFFFFF, ($l40 + 992) & 0xFFFFFFFF);
continue 1;
}
B122:
if (((($l23 & 1) === 0))) { goto B191; }
if ((((namespace\__loadI328U($l3 + 36)) !== 8))) { goto B191; }
if (((($l47 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B191; }
$t34 = namespace\__loadI64($l1 + 736);
$l57 = (namespace\__loadI32($l3 + 32));
if ((!(($l57 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B190; }
$l59 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 728)) + ((($l57 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3024) & 0xFFFFFFFF)));
$l61 = 0;
$l60 = 0;
if (($l62)) { goto B209; }
namespace\f78(($l40 + 200) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 200));
$l60 = (namespace\__loadI64($l40 + 216));
B209:
namespace\__store24($l40 + 2656, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B222; }
$t43 = namespace\__loadF64($l4);
F949::run(($l40 + 2656) & 0xFFFFFFFF, $t43);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B222:
$l61 = 0;
$l60 = 0;
if ((($l7 === 0))) { goto B236; }
namespace\f78(($l40 + 176) & 0xFFFFFFFF, 0, 0, 0, 8, $l7, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 176));
$l60 = (namespace\__loadI64($l40 + 192));
B236:
namespace\__store24($l40 + 2632, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B249; }
$t48 = namespace\__loadF64($l6);
F949::run(($l40 + 2632) & 0xFFFFFFFF, $t48);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
B249:
$l61 = 0;
$l60 = 0;
if ((($l9 === 0))) { goto B263; }
namespace\f78(($l40 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l9, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 152));
$l60 = (namespace\__loadI64($l40 + 168));
B263:
namespace\__store24($l40 + 2608, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B276; }
$t53 = namespace\__loadF64($l8);
F949::run(($l40 + 2608) & 0xFFFFFFFF, $t53);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
B276:
$l61 = 0;
$l60 = 0;
if ((($l11 === 0))) { goto B290; }
namespace\f78(($l40 + 128) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 128));
$l60 = (namespace\__loadI64($l40 + 144));
B290:
namespace\__store24($l40 + 2584, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B303; }
$t58 = namespace\__loadI328U($l10);
F963::run(($l40 + 2584) & 0xFFFFFFFF, $t58);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B303:
$l61 = 0;
$l60 = 0;
if ((($l13 === 0))) { goto B317; }
namespace\f78(($l40 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, $l13, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 104));
$l60 = (namespace\__loadI64($l40 + 120));
B317:
namespace\__store24($l40 + 2560, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B330; }
$t63 = namespace\__loadI32($l12);
F2454::run(($l40 + 2560) & 0xFFFFFFFF, $t63);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
B330:
$l61 = 0;
$l60 = 0;
if ((($l15 === 0))) { goto B344; }
namespace\f78(($l40 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, $l15, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 80));
$l60 = (namespace\__loadI64($l40 + 96));
B344:
namespace\__store24($l40 + 2536, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B357; }
$t68 = namespace\__loadI32($l14);
namespace\f134(($l40 + 2536) & 0xFFFFFFFF, $t68);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 1;
}
B357:
$l61 = 0;
$l60 = 0;
if ((($l27 === 0))) { goto B371; }
namespace\f78(($l40 + 56) & 0xFFFFFFFF, 0, 0, 0, 16, $l27, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 56));
$l60 = (namespace\__loadI64($l40 + 72));
B371:
namespace\__store24($l40 + 2512, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B384; }
$l61 = (namespace\f74(($l40 + 2512) & 0xFFFFFFFF, 16, 378967519));
namespace\__storeI64($l61 + 8, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l61, (namespace\__loadI64($l26)));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l26 = ($l26 + 16) & 0xFFFFFFFF;
continue 1;
}
B384:
$l61 = 0;
$l60 = 0;
if ((($l29 === 0))) { goto B402; }
namespace\f78(($l40 + 32) & 0xFFFFFFFF, 0, 0, 0, 16, $l29, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 32));
$l60 = (namespace\__loadI64($l40 + 48));
B402:
namespace\__store24($l40 + 2488, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B415; }
$l61 = (namespace\f74(($l40 + 2488) & 0xFFFFFFFF, 16, 378967519));
namespace\__storeI64($l61 + 8, (namespace\__loadI64($l28 + 8)));
namespace\__storeI64($l61, (namespace\__loadI64($l28)));
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l28 = ($l28 + 16) & 0xFFFFFFFF;
continue 1;
}
B415:
namespace\__storeI328($l40 + 408, 0);
$l61 = (namespace\__loadI32($l1 + 4424));
namespace\__fill($__bloodpdfEngineM, $l56, 0, 96);
namespace\__storeI64($l55 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l55 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l55, (namespace\__loadI64($l3)));
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l54, (namespace\__loadI64($l40 + 2560)));
namespace\__storeI64($l54 + 8, (namespace\__loadI64($l40 + 2568)));
namespace\__storeI64($l54 + 16, (namespace\__loadI64($l40 + 2576)));
namespace\__storeI64($l53, (namespace\__loadI64($l30)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l30 + 8)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l31 + 8)));
namespace\__storeI64($l52, (namespace\__loadI64($l31)));
namespace\__storeI64($l51 + 8, (namespace\__loadI64($l32 + 8)));
namespace\__storeI64($l51, (namespace\__loadI64($l32)));
namespace\__storeI64($l50 + 8, (namespace\__loadI64($l33 + 8)));
namespace\__storeI64($l50, (namespace\__loadI64($l33)));
namespace\__storeI64($l49 + 16, (namespace\__loadI64($l36 + 16)));
namespace\__storeI64($l49 + 8, (namespace\__loadI64($l36 + 8)));
namespace\__storeI64($l49, (namespace\__loadI64($l36)));
$l62 = ($l1 + 4416) & 0xFFFFFFFF;
$l60 = (namespace\__loadI64($l40 + 816));
if ((($l60 > 0))) { goto B474; }
if ((($l60 !== -5764607523034234880))) { goto B473; }
B474:
namespace\f73($l49);
B473:
namespace\__storeI64($l40 + 896, 0);
namespace\__storeI64($l40 + 888, 0);
namespace\__storeI64($l40 + 512, (namespace\__loadI64($l40 + 2656)));
namespace\__storeI64($l40 + 520, (namespace\__loadI64($l40 + 2664)));
namespace\__storeI64($l40 + 528, (namespace\__loadI64($l40 + 2672)));
namespace\__storeI64($l40 + 536, (namespace\__loadI64($l40 + 2632)));
namespace\__storeI64($l40 + 544, (namespace\__loadI64($l40 + 2640)));
namespace\__storeI64($l40 + 552, (namespace\__loadI64($l40 + 2648)));
namespace\__storeI64($l40 + 560, (namespace\__loadI64($l40 + 2608)));
namespace\__storeI64($l40 + 568, (namespace\__loadI64($l40 + 2616)));
namespace\__storeI64($l40 + 576, (namespace\__loadI64($l40 + 2624)));
namespace\__storeI32($l40 + 968, $l18);
namespace\__storeI32($l40 + 972, $l57);
namespace\__storeI64($l40 + 904, 0);
namespace\__storeI64($l40 + 912, 0);
namespace\__storeI64($l40 + 920, 0);
namespace\__storeI32($l40 + 980, 0);
namespace\__storeI64($l40 + 600, (namespace\__loadI64($l40 + 2600)));
namespace\__storeI64($l40 + 592, (namespace\__loadI64($l40 + 2592)));
namespace\__storeI64($l40 + 584, (namespace\__loadI64($l40 + 2584)));
namespace\__storeI64($l40 + 632, (namespace\__loadI64($l40 + 2536)));
namespace\__storeI64($l40 + 640, (namespace\__loadI64($l40 + 2544)));
namespace\__storeI64($l40 + 648, (namespace\__loadI64($l40 + 2552)));
namespace\__storeI328($l40 + 987, $l42);
namespace\__storeI328($l40 + 986, $l43);
namespace\__storeI328($l40 + 985, $l44);
namespace\__storeI328($l40 + 984, $l45);
namespace\__storeF64($l40 + 936, $l20);
namespace\__storeF64($l40 + 928, $l19);
namespace\__storeI64($l40 + 752, (namespace\__loadI64($l40 + 2512)));
namespace\__storeI64($l40 + 760, (namespace\__loadI64($l40 + 2520)));
namespace\__storeI64($l40 + 768, (namespace\__loadI64($l40 + 2528)));
namespace\__storeI64($l40 + 792, (namespace\__loadI64($l40 + 2504)));
namespace\__storeI64($l40 + 784, (namespace\__loadI64($l40 + 2496)));
namespace\__storeI64($l40 + 776, (namespace\__loadI64($l40 + 2488)));
namespace\__storeI32($l40 + 976, $l59);
namespace\__storeF64($l40 + 960, $l63);
namespace\__storeF64($l40 + 952, $l35);
namespace\__storeF64($l40 + 944, $l34);
$t125 = namespace\f74($l62, 584, 378967519);
namespace\__copy($__bloodpdfEngineM, $t125, ($l40 + 408) & 0xFFFFFFFF, 584);
namespace\__storeF64($l40 + 1320, namespace\__u64tof(((\is_int($v64 = $l47 * 20) ? $v64 : namespace\__mul64($l47, 20)))));
namespace\__storeF64($l40 + 1312, $l34);
namespace\__storeI64($l40 + 1304, 0);
namespace\__storeF64($l40 + 1296, $l63);
namespace\__zero24($l40 + 992);
F146::run(($l40 + 2384) & 0xFFFFFFFF, 8, ($l40 + 1296) & 0xFFFFFFFF, $l57, 0, $l61, 0, ($l40 + 992) & 0xFFFFFFFF);
namespace\__storeI328($l40 + 2487, 1);
namespace\__copy($__bloodpdfEngineM, $l0, ($l40 + 2384) & 0xFFFFFFFF, 104);
goto B97;
B191:
$l60 = 0;
namespace\__zero24($l40 + 2360);
if (($l57)) { goto B563; }
$l61 = 0;
if ((($l47 === 0))) { goto B567; }
namespace\f78(($l40 + 272) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 272));
$l60 = (namespace\__loadI64($l40 + 288));
B567:
namespace\__store24($l40 + 2336, $l60, 0, $l61);
$l61 = ($l46 + 28) & 0xFFFFFFFF;
$l64 = 0.0;
$l60 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== $l60))) { goto B586; }
if ((((namespace\__loadI64($l40 + 2376)) === 0))) { goto B589; }
namespace\f85((namespace\__loadI6432U($l40 + 2360)));
B589:
$t134 = namespace\__loadI32($l3);
$t135 = namespace\__loadI64($l3 + 8);
$t136 = namespace\__loadI64($l3 + 16);
F1158::run($t134, $t135, $t136);
namespace\__zero24($l3);
if ((($l41 === 0))) { goto B604; }
$l35 = 0.0;
$l64 = $l64 - $l20;
if (((((int)(($l64 >= (0.0)))) === 0))) { goto B603; }
$l35 = $l64;
if ((($l64 != (0.0)))) { goto B603; }
B604:
$l35 = 0.0;
B603:
namespace\__storeF64($l40 + 1264, $l35);
namespace\__storeF64($l40 + 1256, $l34);
namespace\__storeI64($l40 + 1248, 0);
namespace\__storeF64($l40 + 1240, $l63);
$t140 = namespace\__loadI328U($l3 + 36);
$l61 = (namespace\__loadI32($l3 + 32));
F146::run(($l40 + 2128) & 0xFFFFFFFF, $t140, ($l40 + 1240) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2336) & 0xFFFFFFFF);
$t142 = namespace\__loadI328U($l3 + 24);
F2488::run($l1, $l2, ($l40 + 2128) & 0xFFFFFFFF, $t142, $l61, 0, $l16, $l17, $l20);
if ((((namespace\__loadI648U($l3 + 24)) !== 1))) { goto B627; }
F962::run($l1, $l2, ($l40 + 2128) & 0xFFFFFFFF);
B627:
namespace\__copy($__bloodpdfEngineM, $l0, ($l40 + 2128) & 0xFFFFFFFF, 104);
goto B97;
B586:
$l58 = (\is_int($v64 = $l38 + $l60) ? $v64 : namespace\__add64($l38, $l60));
if (((($l58 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B562; }
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (\ord($__bloodpdfEngineM[$addr]));
namespace\__zero24($l40 + 1272);
F1157::run(($l40 + 2232) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l60, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l63, $l64, ($l40 + 2360) & 0xFFFFFFFF, $l37, $l58, $l39, ($l40 + 1272) & 0xFFFFFFFF);
if (($addr = $l40 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B646; }
namespace\f85((namespace\__loadI6432U($l40 + 1272)));
B646:
if (($addr = $l40 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = ($l57 & 1) ? $l64 : ($l20 + ($l64 + $t150));
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l41 = namespace\__add64($l41, ((($l57 ^ 4294967295)) & 1));
namespace\f114(($l40 + 2336) & 0xFFFFFFFF, ($l40 + 2232) & 0xFFFFFFFF);
continue 1;
}
B563:
$l65 = (namespace\f272($l47, 8, 378967519));
$l66 = (namespace\f272($l47, 1, 378967519));
$l67 = (namespace\f272($l47, 1, 378967519));
namespace\f78(($l40 + 248) & 0xFFFFFFFF, 0, 0, 0, 24, $l47, 0, 378967519);
namespace\__storeI64($l40 + 2112, 0);
namespace\__storeI32($l40 + 2108, 0);
namespace\__storeI64($l40 + 2120, (namespace\__loadI64($l40 + 264)));
namespace\__storeI6432($l40 + 2104, (namespace\__loadI64($l40 + 248)));
namespace\f78(($l40 + 224) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
namespace\__storeI64($l40 + 2088, 0);
namespace\__storeI32($l40 + 2084, 0);
namespace\__storeI64($l40 + 2096, (namespace\__loadI64($l40 + 240)));
namespace\__storeI6432($l40 + 2080, (namespace\__loadI64($l40 + 224)));
$l23 = ($l65 & 0xFFFFFFFF);
$l55 = ($l66 & 0xFFFFFFFF);
$l50 = ($l67 & 0xFFFFFFFF);
$l54 = ($l46 + 60) & 0xFFFFFFFF;
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== $l68))) { goto B698; }
if ((((namespace\__loadI64($l40 + 2376)) === 0))) { goto B701; }
namespace\f85((namespace\__loadI6432U($l40 + 2360)));
B701:
$l15 = 0;
namespace\__zero24($l40 + 2000);
$l10 = (namespace\__loadI32($l40 + 2104));
$l68 = (namespace\__loadI64($l40 + 2112));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l15;
if ((($l47 === $l29))) { goto B697; }
$l15 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l61 = ($l29 & 0xFFFFFFFF);
$l62 = ($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l62 + 28)))) { continue 1; }
$l41 = (\is_int($v64 = $l47 - $l29) ? $v64 : namespace\__sub64($l47, $l29));
$l57 = 24;
$l28 = ($l10 + ((($l61 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l62 + 8));
$l60 = 0;
$l61 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l60))) { continue 2; }
$l58 = (namespace\__loadI6416U((((namespace\__loadI32($l62)) + $l61) & 0xFFFFFFFF)));
$l58 = ((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? $l41 : $l58;
if (((($l58 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B738; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B696; }
$t173 = namespace\__loadI64($l28 + 8);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t173 ^ \PHP_INT_MIN)))) { goto B738; }
$l64 = (namespace\__loadF64((((namespace\__loadI32($l28)) + $l57) & 0xFFFFFFFF)));
$l59 = (F68::run(($l40 + 2000) & 0xFFFFFFFF, 32, 378967519));
namespace\__storeF64($l59 + 24, $l64);
namespace\__storeI64($l59 + 16, $l58);
namespace\__storeI64($l59 + 8, (\is_int($v64 = $l58 + $l29) ? $v64 : namespace\__add64($l58, $l29)));
namespace\__storeI64($l59, $l29);
B738:
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l61 = ($l61 + 28) & 0xFFFFFFFF;
$l57 = ($l57 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
B698:
$l49 = ($l68 & 0xFFFFFFFF);
$l62 = ($l46 + (($l49 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l62 + 28)) !== 1))) { goto B695; }
$l69 = (\is_int($v64 = $l47 - $l68) ? $v64 : namespace\__sub64($l47, $l68));
$l70 = (namespace\__loadI64($l62 + 8));
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l70))) { goto B777; }
$l61 = ($l58 & 0xFFFFFFFF);
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
$l60 = (namespace\__loadI6416U((((((namespace\__loadI32($l62)) + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 22) & 0xFFFFFFFF)));
$l60 = ((($l69 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l69 : $l60;
if (((($l60 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { continue 1; }
$l41 = (\is_int($v64 = $l60 + $l68) ? $v64 : namespace\__add64($l60, $l68));
$l60 = $l68;
$l61 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l57 = ($l61 + 32) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
if ((!(($l60 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { continue 2; }
$l59 = (namespace\__loadI328U($l61));
$l61 = $l57;
if (($l59)) { continue 1; }
goto B695;
}
break;
}
B777:
if (((namespace\__loadI328U($l1 + 4691)))) { goto B695; }
namespace\__storeI64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l61 = (namespace\f74(($l40 + 2104) & 0xFFFFFFFF, 24, 378967519));
namespace\__zero24($l61);
goto B694;
B697:
$l69 = (namespace\__loadI64($l40 + 2008));
$l13 = (((1 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : 1;
$l62 = 0;
$l59 = (namespace\__loadI32($l40 + 2000));
$l60 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 !== $l13))) { goto B829; }
$l28 = ($l46 + 28) & 0xFFFFFFFF;
$l25 = ($l46 + 4294967292) & 0xFFFFFFFF;
$l26 = ($l46 + 60) & 0xFFFFFFFF;
$l14 = ($l50 + 1) & 0xFFFFFFFF;
$l8 = ($l23 + 8) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l69))) { goto B848; }
$l61 = ($l59 + (((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l61));
$l29 = ((($l47 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l47;
$l27 = (namespace\__loadI64($l61 + 8));
$l58 = ((($l27 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l27;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l35 = (namespace\__loadF64($l61 + 24));
$l64 = 0.0;
$l41 = 0;
$l60 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l28 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l60))) { goto B846; }
if ((($l29 === $l60))) { goto B847; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l62 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
if (($l62)) { continue 1; }
break;
}
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$t202 = namespace\__loadF64((($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l64 = $l64 + $t202;
continue 1;
}
B848:
if ((((namespace\__loadI64($l40 + 2016)) === 0))) { goto B890; }
namespace\f85($l59);
B890:
namespace\f85($l67 & 4294967295);
namespace\f85($l66 & 4294967295);
$l24 = ($l37 + 8) & 0xFFFFFFFF;
$l25 = ($l1 + 4104) & 0xFFFFFFFF;
$l35 = 0.0;
$l71 = (namespace\__loadI64($l40 + 2120));
$l9 = $l47;
$l11 = 0;
$l67 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = ((($l9 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l9;
$l26 = ($l46 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l68))) { goto B913; }
if ((($l11 !== $l70))) { goto B912; }
namespace\f48(189483759, 1139);
namespace\__trap();
B913:
namespace\f85($l65 & 4294967295);
$t208 = namespace\__loadI32($l3);
$t209 = namespace\__loadI64($l3 + 8);
$t210 = namespace\__loadI64($l3 + 16);
F1158::run($t208, $t209, $t210);
namespace\__zero24($l3);
$l60 = (namespace\__loadI64(0 + 1299160));
$l47 = $l60 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l47 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1)))) | ($l60 & -4294967296));
F1149::run($l10, ($l10) ? ((($l71 === 0)) ? $l68 : 0) : $l68, $l71);
namespace\__storeI6432(0 + 1299160, $l60);
if ((($l67 === 0))) { goto B936; }
$l64 = 0.0;
$l35 = $l35 - $l20;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B935; }
$l64 = $l35;
if ((($l35 != (0.0)))) { goto B935; }
B936:
$l64 = 0.0;
B935:
namespace\__storeF64($l40 + 1144, $l64);
namespace\__storeF64($l40 + 1136, $l34);
namespace\__storeI64($l40 + 1128, 0);
namespace\__storeF64($l40 + 1120, $l63);
$t215 = namespace\__loadI328U($l3 + 36);
$l61 = (namespace\__loadI32($l3 + 32));
F146::run(($l40 + 1392) & 0xFFFFFFFF, $t215, ($l40 + 1120) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2080) & 0xFFFFFFFF);
$t217 = namespace\__loadI328U($l3 + 24);
$t218 = namespace\__loadI328U($l3 + 37);
F2488::run($l1, $l2, ($l40 + 1392) & 0xFFFFFFFF, $t217, $l61, $t218, $l16, $l17, $l20);
if ((((namespace\__loadI648U($l3 + 24)) !== 1))) { goto B960; }
F962::run($l1, $l2, ($l40 + 1392) & 0xFFFFFFFF);
B960:
namespace\__copy($__bloodpdfEngineM, $l0, ($l40 + 1392) & 0xFFFFFFFF, 104);
goto B97;
B912:
if ((($l11 === $l47))) { goto B976; }
$l57 = ($l11 & 0xFFFFFFFF);
$l61 = ($l10 + ((($l57 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l62 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 0;
$l59 = ($l46 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = (namespace\__loadI32($l59 + 24));
if ((($l57 === 4294967295))) { goto B983; }
$t224 = namespace\__loadI64($l1 + 2432);
if ((!(($l57 ^ \PHP_INT_MIN) < ($t224 ^ \PHP_INT_MIN)))) { goto B983; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B983:
$l69 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l15 = (namespace\__loadI64($l61 + 16));
$l27 = (namespace\__loadI64($l61 + 8));
$l8 = (namespace\__loadI32($l61 + 4));
$l28 = (namespace\__loadI32($l61));
$l64 = (namespace\__loadF64($l62));
if ((((namespace\__loadI328U($l59 + 28)) !== 1))) { goto B1007; }
if (((((namespace\__loadI328U($l1 + 4691)) & 1) === 0))) { goto B969; }
B1007:
$l41 = 0;
$l13 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = ((($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l41;
$l61 = ($l41 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ((($l28 + ((($l61 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l60 = $l41;
if ((($l27 === $l60))) { goto B1023; }
if ((($l58 === $l60))) { goto B975; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l62 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 104) & 0xFFFFFFFF;
if (($l62 & 4)) { continue 1; }
break;
}
$t241 = namespace\__loadI64($l59 + 8);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t241 ^ \PHP_INT_MIN)))) { goto B974; }
$l61 = ((namespace\__loadI32($l59)) + ((($l57 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l40 + 1616, (namespace\__loadI64($l61 + 16)));
namespace\__storeI64($l40 + 1600, (namespace\__loadI64($l61)));
namespace\__storeI64($l40 + 1608, (namespace\__loadI64($l61 + 8)));
namespace\__storeI32($l40 + 1624, (namespace\__loadI32($l61 + 24)));
$t248 = namespace\__loadI6416U($l40 + 1622);
$l60 = (\is_int($v64 = $l11 + $t248) ? $v64 : namespace\__add64($l11, $t248));
$l9 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l47 : $l60;
$l46 = ((namespace\__loadI32($l3)) + 28) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l3 + 8));
$l66 = 0;
$l19 = 0.0;
$l26 = (namespace\__loadI328U($l1 + 4691)) & 1;
$l60 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = ((($l9 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l9;
$l29 = ((($l70 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l70;
$l61 = ($l60 & 0xFFFFFFFF);
$l62 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l60))) { goto B1072; }
if ((($l29 === $l60))) { goto B973; }
$l62 = ($l62 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
if ((((namespace\__loadI328U($l61)) !== 1))) { goto B1081; }
$l61 = ($l61 + 32) & 0xFFFFFFFF;
if ((($l26 === 0))) { continue 1; }
B1081:
break;
}
$l66 = (\is_int($v64 = $l66 + 1) ? $v64 : namespace\__add64($l66, 1));
$t257 = namespace\__loadF64((($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $l19 + $t257;
continue 1;
B1072:
break;
}
$l19 = (((1 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN))) ? ($l19 + ($l20 * (namespace\__u64tof(((\is_int($v64 = $l66 + -1) ? $v64 : namespace\__add64($l66, -1))))))) : $l19;
if ((($l15 !== 0))) { goto B1099; }
namespace\__storeI64($l40 + 1008, 0);
namespace\__storeI64($l40 + 1000, $l13);
$l8 = 0;
namespace\__storeI32($l40 + 996, 0);
namespace\__storeI32($l40 + 992, $l28);
namespace\f519(($l40 + 992) & 0xFFFFFFFF, $l13, $l13, 378967519);
$l15 = (namespace\__loadI64($l40 + 1008));
$l13 = (namespace\__loadI64($l40 + 1000));
$l28 = (namespace\__loadI32($l40 + 992));
B1099:
F1150::run($l1, $l2, ($l28 + ((($l57 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l40 + 1600) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l19, $l35);
continue 1;
B1023:
break;
}
namespace\__storeI64($l40 + 1008, $l15);
namespace\__storeI64($l40 + 1000, $l13);
namespace\__storeI32($l40 + 996, $l8);
namespace\__storeI32($l40 + 992, $l28);
namespace\__storeF64($l40 + 1176, $l64);
namespace\__storeF64($l40 + 1168, $l34);
namespace\__storeF64($l40 + 1160, $l35);
namespace\__storeF64($l40 + 1152, $l63);
F146::run(($l40 + 1496) & 0xFFFFFFFF, 10, ($l40 + 1152) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 992) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l37)))) { goto B972; }
goto B971;
B976:
namespace\f48(189483759, 1144);
namespace\__trap();
B975:
namespace\f48(189483759, 1309);
namespace\__trap();
B974:
namespace\f48(189483759, 1318);
namespace\__trap();
B973:
namespace\f48(189483759, 1341);
namespace\__trap();
B972:
$l60 = (F148::run(($l40 + 1496) & 0xFFFFFFFF, $l25));
$l41 = (\is_int($v64 = $l38 + $l11) ? $v64 : namespace\__add64($l38, $l11));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1148; }
namespace\f45(189483759, 1420);
namespace\__trap();
B1148:
F1151::run($l48, $l24, $l41, $l4, $l5, $l6, $l7, $l22);
namespace\__storeI328($l40 + 296, 1);
$l41 = (namespace\__loadI64($l1 + 4112));
if ((!(($l60 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B970; }
$l61 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B1163; }
namespace\__store24($l40 + 992, 0, $l41, $l61);
namespace\f149(($l40 + 992) & 0xFFFFFFFF, $l41, $l41, 378967519);
$l61 = (namespace\__loadI32($l40 + 992));
$l41 = (namespace\__loadI64($l40 + 1000));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l40 + 1008)), $l41, $l61);
B1163:
$l61 = ($l61 + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l61)) !== 1))) { goto B1182; }
F755::run($l61);
B1182:
namespace\__copy($__bloodpdfEngineM, $l61, ($l40 + 296) & 0xFFFFFFFF, 112);
B971:
$l61 = (namespace\__loadI32($l59 + 24));
if ((($l61 === 4294967295))) { goto B1191; }
F871::run($l1, ($l40 + 1496) & 0xFFFFFFFF, $l61, $l36);
F962::run($l1, $l2, ($l40 + 1496) & 0xFFFFFFFF);
B1191:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l35 = $l20 + ($l35 + $l64);
namespace\f114(($l40 + 2080) & 0xFFFFFFFF, ($l40 + 1496) & 0xFFFFFFFF);
$l46 = (namespace\__loadI32($l3));
$l9 = (namespace\__loadI64($l3 + 8));
$l11 = $l69;
continue 2;
B970:
namespace\f48(189483759, 1411);
namespace\__trap();
B969:
$l60 = 0;
namespace\__zero24($l40 + 1976);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l27))) { goto B1216; }
$l61 = ($l60 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l40 + 1768) & 0xFFFFFFFF, ($l28 + ((($l61 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, 104);
if ((($l15 !== 0))) { goto B1223; }
F310::run(($l40 + 1768) & 0xFFFFFFFF);
B1223:
$l29 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
namespace\__copy($__bloodpdfEngineM, ($l40 + 1872) & 0xFFFFFFFF, ($l40 + 1768) & 0xFFFFFFFF, 104);
$t282 = namespace\__loadI64($l59 + 8);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t282 ^ \PHP_INT_MIN)))) { goto B1231; }
if (((namespace\__loadI328U($l40 + 1975)) & 4)) { goto B1237; }
$l61 = ((namespace\__loadI32($l59)) + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l40 + 1752, (namespace\__loadI64($l61 + 16)));
namespace\__storeI64($l40 + 1736, (namespace\__loadI64($l61)));
namespace\__storeI64($l40 + 1744, (namespace\__loadI64($l61 + 8)));
namespace\__storeI32($l40 + 1760, (namespace\__loadI32($l61 + 24)));
$t291 = namespace\__loadI6416U($l40 + 1758);
$l60 = (\is_int($v64 = $l11 + $t291) ? $v64 : namespace\__add64($l11, $t291));
if ((!namespace\__ltu64($l69, (((($l60 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l60 : $l47)))) { goto B1236; }
$l41 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l47 : $l60;
$l64 = 0.0;
$l13 = 0;
$l60 = $l11;
goto B1235;
B1237:
$t293 = namespace\__loadI32($l40 + 1904);
$t294 = namespace\__loadI64($l40 + 1912);
$t295 = namespace\__loadI64($l40 + 1920);
namespace\f456($t293, $t294, $t295);
$l60 = $l29;
continue 1;
B1236:
$t296 = namespace\__loadI32($l40 + 1904);
$t297 = namespace\__loadI64($l40 + 1912);
$t298 = namespace\__loadI64($l40 + 1920);
namespace\f456($t296, $t297, $t298);
$l60 = $l29;
continue 1;
B1235:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = ((($l9 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l9;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l26 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l60))) { goto B1281; }
if ((($l58 === $l60))) { goto B1230; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l62 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
if (($l62)) { continue 1; }
break;
}
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$t303 = namespace\__loadF64((($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l64 = $l64 + $t303;
continue 1;
B1281:
break;
}
if ((((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1305; }
$t305 = ($l13 & 0xFFFFFFFF);
if ($t305 === 0) { goto B1308; } elseif ($t305 === 1) { goto B1304; } else { goto B1308; }
B1308:
$t306 = namespace\__loadI32($l40 + 1904);
$t307 = namespace\__loadI64($l40 + 1912);
$t308 = namespace\__loadI64($l40 + 1920);
namespace\f456($t306, $t307, $t308);
$l60 = $l29;
continue 1;
B1305:
$l64 = $l64 + ($l20 * (namespace\__u64tof(((\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1))))));
B1304:
F1150::run($l1, $l2, ($l40 + 1872) & 0xFFFFFFFF, ($l40 + 1736) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l64, $l35);
namespace\f114(($l40 + 1976) & 0xFFFFFFFF, ($l40 + 1872) & 0xFFFFFFFF);
$l60 = $l29;
continue 1;
B1231:
$t309 = namespace\__loadI32($l40 + 1904);
$t310 = namespace\__loadI64($l40 + 1912);
$t311 = namespace\__loadI64($l40 + 1920);
namespace\f456($t309, $t310, $t311);
$l60 = $l29;
continue 1;
B1230:
break;
}
namespace\f48(189483759, 1217);
namespace\__trap();
B1216:
$l60 = (namespace\__loadI64(0 + 1299160));
$l41 = $l60 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l41 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1)))) | ($l60 & -4294967296));
namespace\f154($l28, ($l28) ? ((($l15 === 0)) ? $l27 : 0) : $l27, $l15);
namespace\__storeI6432(0 + 1299160, $l60);
namespace\__storeI64($l40 + 1208, 0);
namespace\__storeF64($l40 + 1200, $l34);
namespace\__storeF64($l40 + 1192, $l35);
namespace\__storeF64($l40 + 1184, $l63);
F146::run(($l40 + 1632) & 0xFFFFFFFF, 10, ($l40 + 1184) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 1976) & 0xFFFFFFFF);
namespace\f114(($l40 + 2080) & 0xFFFFFFFF, ($l40 + 1632) & 0xFFFFFFFF);
$l11 = $l69;
continue 1;
}
break;
}
B847:
namespace\f48(189483759, 852);
namespace\__trap();
B846:
$l64 = (((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? ($l64 + ($l20 * (namespace\__u64tof(((\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1))))))) : $l64;
if ((($l35 <= ($l64 + (0.001))))) { continue 1; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { continue 1; }
$l35 = $l35 - $l64;
$l9 = 0;
$l41 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l60 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l47;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l28 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l60))) { goto B1375; }
if ((($l15 === $l60))) { goto B1368; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l62 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
if (($l62)) { continue 1; }
break;
}
$t319 = namespace\__loadI648U((($l50 + $l57) & 0xFFFFFFFF));
$l9 = (\is_int($v64 = $l9 + $t319) ? $v64 : namespace\__add64($l9, $t319));
continue 1;
B1375:
break;
}
if ((($l9 !== 0))) { goto B1398; }
$l72 = 0.0;
$l60 = $l13;
$l19 = 0.0;
goto B1397;
B1398:
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l14 + $l62) & 0xFFFFFFFF;
$l64 = namespace\__fdiv($l35, (namespace\__u64tof($l9)));
$l61 = ($l26 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l8 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l41))) { continue 2; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B843; }
if (((namespace\__loadI328U($l61)))) { goto B1417; }
if ((((namespace\__loadI328U($l57)) !== 1))) { goto B1417; }
$t327 = namespace\__loadF64($l62);
namespace\__storeF64($l62, $l64 + $t327);
B1417:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
B1397:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l62 = ($l60 & 0xFFFFFFFF);
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l60))) { goto B1439; }
if ((($l29 === $l60))) { goto B842; }
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
if (((namespace\__loadI328U($l61)))) { goto B1448; }
$l64 = (namespace\__loadF64($l57));
if ((($l64 > (0.001)))) { goto B1447; }
B1448:
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l62 = ($l62 + 1) & 0xFFFFFFFF;
continue 1;
B1447:
break;
}
$l19 = ((namespace\__loadI328U((($l55 + $l62) & 0xFFFFFFFF)))) ? $l19 : ($l19 + $l64);
$l72 = $l72 + $l64;
continue 1;
B1439:
break;
}
if (((((int)(($l19 > (0.001)))) === 0))) { goto B1471; }
$l60 = (\is_int($v64 = $l58 - $l13) ? $v64 : namespace\__sub64($l58, $l13));
$l41 = (\is_int($v64 = $l29 - $l13) ? $v64 : namespace\__sub64($l29, $l13));
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l55 + $l62) & 0xFFFFFFFF;
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { continue 2; }
if ((($l41 === 0))) { goto B841; }
if (((namespace\__loadI328U($l61)))) { goto B1486; }
if (((namespace\__loadI328U($l57)))) { goto B1486; }
$l64 = (namespace\__loadF64($l62));
if (((((int)(($l64 > (0.001)))) === 0))) { goto B1486; }
namespace\__storeF64($l62, $l64 + ($l35 * (namespace\__fdiv($l64, $l19))));
B1486:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
B1471:
if (((((int)(($l72 <= (0.001)))) === 0))) { goto B1507; }
$l61 = ($l25 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1514; }
$l27 = $l13;
goto B1511;
B1514:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B840; }
$l57 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 4294967264) & 0xFFFFFFFF;
if (($l57)) { continue 1; }
break;
}
B1511:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B839; }
$l61 = ($l27 & 0xFFFFFFFF);
if (((namespace\__loadI328U((((($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF))))) { continue 1; }
$l61 = ($l23 + (($l61 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t352 = namespace\__loadF64($l61);
namespace\__storeF64($l61, $l35 + $t352);
continue 1;
B1507:
$l60 = (\is_int($v64 = $l58 - $l13) ? $v64 : namespace\__sub64($l58, $l13));
$l41 = (\is_int($v64 = $l29 - $l13) ? $v64 : namespace\__sub64($l29, $l13));
$l57 = ($l13 & 0xFFFFFFFF);
$l61 = ($l28 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { continue 2; }
if ((($l41 === 0))) { goto B838; }
if (((namespace\__loadI328U($l61)))) { goto B1553; }
$l64 = (namespace\__loadF64($l57));
if (((((int)(($l64 > (0.001)))) === 0))) { goto B1553; }
namespace\__storeF64($l57, $l64 + ($l35 * (namespace\__fdiv($l64, $l72))));
B1553:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
continue 1;
}
B1368:
break;
}
namespace\f48(189483759, 913);
namespace\__trap();
B843:
namespace\f48(189483759, 945);
namespace\__trap();
B842:
namespace\f48(189483759, 975);
namespace\__trap();
B841:
namespace\f48(189483759, 1021);
namespace\__trap();
B840:
namespace\f48(189483759, 1066);
namespace\__trap();
B839:
namespace\f48(189483759, 1082);
namespace\__trap();
B838:
namespace\f48(189483759, 1103);
namespace\__trap();
B829:
$l27 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l64 = (namespace\__loadF64($l61 + 24));
$l29 = (namespace\__loadI64($l61 + 16));
$l41 = (namespace\__loadI64($l61 + 8));
$l15 = (namespace\__loadI64($l61));
$l57 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l60 === 0))) === 0))) { goto B1607; }
$l60 = 0;
goto B1604;
B1607:
$l61 = ($l59 + $l57) & 0xFFFFFFFF;
$l58 = (namespace\__loadI64((($l61 + 8) & 0xFFFFFFFF)));
if (((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1613; }
if ((($l58 !== $l41))) { goto B1604; }
$t367 = namespace\__loadI64((($l61 + 16) & 0xFFFFFFFF));
if ((!(($l29 ^ \PHP_INT_MIN) < ($t367 ^ \PHP_INT_MIN)))) { goto B1604; }
B1613:
$t369 = namespace\__loadI64($l61);
namespace\__storeI64((($l61 + 32) & 0xFFFFFFFF), $t369);
$t370 = namespace\__loadI64($l61 + 8);
namespace\__storeI64((($l61 + 40) & 0xFFFFFFFF), $t370);
$t371 = namespace\__loadI64($l61 + 16);
namespace\__storeI64((($l61 + 48) & 0xFFFFFFFF), $t371);
$t372 = namespace\__loadI64($l61 + 24);
namespace\__storeI64((($l61 + 56) & 0xFFFFFFFF), $t372);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l57 = ($l57 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
B1604:
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l61 + 24, $l64);
namespace\__storeI64($l61 + 16, $l29);
namespace\__storeI64($l61 + 8, $l41);
namespace\__storeI64($l61, $l15);
$l62 = ($l62 + 32) & 0xFFFFFFFF;
$l60 = $l27;
continue 1;
}
B696:
namespace\f48(189483759, 745);
namespace\__trap();
B695:
$l60 = (\is_int($v64 = $l38 + $l68) ? $v64 : namespace\__add64($l38, $l68));
if (((($l60 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B691; }
namespace\__zero24($l40 + 1216);
F1148::run(($l40 + 2048) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l68, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, 1, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l35, $l36, ($l40 + 2360) & 0xFFFFFFFF, $l37, $l60, $l39, ($l40 + 1216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l40 + 1232)) === 0))) { goto B1658; }
namespace\f85((namespace\__loadI6432U($l40 + 1216)));
B1658:
$l64 = (namespace\__loadF64($l40 + 2072));
$t378 = namespace\__loadI328U($l1 + 4691);
$t379 = namespace\__loadI328U($l62 + 28);
namespace\__storeF64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($t379) ? (($t378 & 1) ? $l64 : (0.0)) : $l64);
namespace\__storeI64($l40 + 2040, (namespace\__loadI64($l40 + 2064)));
namespace\__storeI64($l40 + 2032, (namespace\__loadI64($l40 + 2056)));
namespace\__storeI64($l40 + 2024, (namespace\__loadI64($l40 + 2048)));
namespace\__storeI64($l40 + 2048, 0);
namespace\__storeI64($l40 + 2056, 0);
namespace\__storeI64($l40 + 2064, 0);
$l57 = (namespace\__loadI32($l62 + 24));
if ((($l57 === 4294967295))) { goto B1679; }
$l61 = 0;
$t385 = namespace\__loadI64($l1 + 2432);
if ((!(($l57 ^ \PHP_INT_MIN) < ($t385 ^ \PHP_INT_MIN)))) { goto B1685; }
$l61 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1685:
$t389 = namespace\__loadI64($l1 + 736);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t389 ^ \PHP_INT_MIN)))) { goto B690; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l61 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF))) !== 1))) { goto B1679; }
namespace\__storeI328((($l55 + $l49) & 0xFFFFFFFF), 1);
B1679:
$l12 = ($l50 + $l49) & 0xFFFFFFFF;
$l49 = ($l55 + $l49) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l47 - $l68) ? $v64 : namespace\__sub64($l47, $l68));
$l60 = (namespace\__loadI64($l62 + 8));
$l61 = 25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1708; }
$l57 = ((namespace\__loadI32($l62)) + $l61) & 0xFFFFFFFF;
$l58 = (namespace\__loadI6416U((($l57 + 4294967293) & 0xFFFFFFFF)));
if ((namespace\__ltu64((((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? $l41 : $l58), 2))) { goto B1714; }
namespace\__storeI328($l12, 1);
goto B1713;
B1714:
if (((namespace\__loadI328U($l57)) & 1)) { goto B1713; }
$l59 = 0;
$t401 = namespace\__loadI64($l1 + 2432);
$l57 = (namespace\__loadI32((($l57 + 4294967271) & 0xFFFFFFFF)));
if ((!(($l57 ^ \PHP_INT_MIN) < ($t401 ^ \PHP_INT_MIN)))) { goto B1728; }
$l59 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1728:
$t406 = namespace\__loadI64($l1 + 736);
if ((!(($l59 ^ \PHP_INT_MIN) < ($t406 ^ \PHP_INT_MIN)))) { goto B689; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l59 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF))) !== 1))) { goto B1713; }
namespace\__storeI328($l49, 1);
B1713:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l61 = ($l61 + 28) & 0xFFFFFFFF;
continue 1;
}
B1708:
$l61 = (namespace\f74(($l40 + 2104) & 0xFFFFFFFF, 24, 378967519));
namespace\__storeI64($l61 + 16, (namespace\__loadI64($l40 + 2040)));
namespace\__storeI64($l61 + 8, (namespace\__loadI64($l40 + 2032)));
namespace\__storeI64($l61, (namespace\__loadI64($l40 + 2024)));
B694:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l54 = ($l54 + 32) & 0xFFFFFFFF;
continue 1;
}
B691:
namespace\f45(189483759, 595);
namespace\__trap();
B690:
namespace\f48(189483759, 620);
namespace\__trap();
B689:
namespace\f48(189483759, 676);
namespace\__trap();
B562:
namespace\f45(189483759, 380);
namespace\__trap();
B190:
namespace\f48(189483759, 130);
namespace\__trap();
B99:
namespace\f48(189483759, 50);
namespace\__trap();
B98:
namespace\f45(189483759, 52);
namespace\__trap();
B97:
$__bloodpdfEngineG0 = ($l40 + 2704) & 0xFFFFFFFF;
}
}
