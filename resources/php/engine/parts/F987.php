<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F987 {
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
$l40 = ($__bloodpdfEngineG0 - 2832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
$l41 = 0;
namespace\__zero24($l40 + 2160);
namespace\__storeI64($l40 + 2152, 0);
$l42 = $l25 & 1;
$l43 = $l24 & 1;
$l44 = $l22 & 1;
$l45 = $l21 & 1;
$l46 = (namespace\__loadI32($l3));
$l47 = (namespace\__loadI64($l3 + 8));
$l48 = ($l40 + 296) & 0xFFFFFFFF;
$l49 = ($l40 + 840) & 0xFFFFFFFF;
$l50 = ($l40 + 912) & 0xFFFFFFFF;
$l51 = ($l40 + 896) & 0xFFFFFFFF;
$l52 = ($l40 + 880) & 0xFFFFFFFF;
$l53 = ($l40 + 864) & 0xFFFFFFFF;
$l54 = ($l40 + 600) & 0xFFFFFFFF;
$l55 = ($l40 + 480) & 0xFFFFFFFF;
$l56 = ($l40 + 648) & 0xFFFFFFFF;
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
namespace\f73($l40, 0, 0, 0, 112, $l47, 0, 378967519);
$l61 = (namespace\__loadI32($l40));
$l60 = (namespace\__loadI64($l40 + 16));
B128:
namespace\__store24($l40 + 2808, $l60, 0, $l61);
$l61 = ($l46 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== 0))) { goto B144; }
$t19 = namespace\__loadI32($l3);
$t20 = namespace\__loadI64($l3 + 8);
$t21 = namespace\__loadI64($l3 + 16);
F1219::run($t19, $t20, $t21);
namespace\__zero24($l3);
namespace\__storeI64($l40 + 1416, 0);
namespace\__storeF64($l40 + 1408, $l34);
namespace\__storeI64($l40 + 1400, 0);
namespace\__storeF64($l40 + 1392, $l63);
$t22 = namespace\__loadI328U($l3 + 36);
$t23 = namespace\__loadI32($l3 + 32);
F141::run($l0, $t22, ($l40 + 1392) & 0xFFFFFFFF, $t23, 0, 0, 0, ($l40 + 2808) & 0xFFFFFFFF);
goto B97;
B144:
$l57 = 0;
$l62 = (namespace\__loadI32($l61));
if ((($l62 === 4294967295))) { goto B164; }
$t26 = namespace\__loadI64($l1 + 2432);
if ((!(($l62 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B164; }
$l57 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B164:
namespace\__zero24($l40 + 1160);
namespace\__storeI64($l40 + 1448, 0);
namespace\__storeF64($l40 + 1440, $l34);
namespace\__storeI64($l40 + 1432, 0);
namespace\__storeF64($l40 + 1424, $l63);
F141::run(($l40 + 1048) & 0xFFFFFFFF, 10, ($l40 + 1424) & 0xFFFFFFFF, $l57, 0, 0, 0, ($l40 + 1160) & 0xFFFFFFFF);
$l47 = (\is_int($v64 = $l47 + -1) ? $v64 : namespace\__add64($l47, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
namespace\f145(($l40 + 2808) & 0xFFFFFFFF, ($l40 + 1048) & 0xFFFFFFFF);
continue 1;
}
B122:
if (((($l23 & 1) === 0))) { goto B191; }
if ((((namespace\__loadI328U($l3 + 36)) !== 8))) { goto B191; }
if (((($l47 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B191; }
$t34 = namespace\__loadI64($l1 + 736);
$l57 = (namespace\__loadI32($l3 + 32));
if ((!(($l57 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B190; }
$l59 = (namespace\__loadI32((((namespace\__loadI32($l1 + 728)) + ((($l57 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3048));
$l61 = 0;
$l60 = 0;
if (($l62)) { goto B209; }
namespace\f73(($l40 + 192) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 192));
$l60 = (namespace\__loadI64($l40 + 208));
B209:
namespace\__store24($l40 + 2784, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B222; }
$t43 = namespace\__loadF64($l4);
F984::run(($l40 + 2784) & 0xFFFFFFFF, $t43);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B222:
$l61 = 0;
$l60 = 0;
if ((($l7 === 0))) { goto B236; }
namespace\f73(($l40 + 168) & 0xFFFFFFFF, 0, 0, 0, 8, $l7, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 168));
$l60 = (namespace\__loadI64($l40 + 184));
B236:
namespace\__store24($l40 + 2760, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B249; }
$t48 = namespace\__loadF64($l6);
F984::run(($l40 + 2760) & 0xFFFFFFFF, $t48);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
B249:
$l61 = 0;
$l60 = 0;
if ((($l9 === 0))) { goto B263; }
namespace\f73(($l40 + 144) & 0xFFFFFFFF, 0, 0, 0, 8, $l9, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 144));
$l60 = (namespace\__loadI64($l40 + 160));
B263:
namespace\__store24($l40 + 2736, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B276; }
$t53 = namespace\__loadF64($l8);
F984::run(($l40 + 2736) & 0xFFFFFFFF, $t53);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
B276:
$l61 = 0;
$l60 = 0;
if ((($l11 === 0))) { goto B290; }
namespace\f73(($l40 + 120) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 120));
$l60 = (namespace\__loadI64($l40 + 136));
B290:
namespace\__store24($l40 + 2712, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B303; }
$t58 = namespace\__loadI328U($l10);
F1000::run(($l40 + 2712) & 0xFFFFFFFF, $t58);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B303:
$l61 = 0;
$l60 = 0;
if ((($l13 === 0))) { goto B317; }
namespace\f73(($l40 + 96) & 0xFFFFFFFF, 0, 0, 0, 4, $l13, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 96));
$l60 = (namespace\__loadI64($l40 + 112));
B317:
namespace\__store24($l40 + 2688, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B330; }
$t63 = namespace\__loadI32($l12);
F2554::run(($l40 + 2688) & 0xFFFFFFFF, $t63);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
B330:
$l61 = 0;
$l60 = 0;
if ((($l15 === 0))) { goto B344; }
namespace\f73(($l40 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l15, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 72));
$l60 = (namespace\__loadI64($l40 + 88));
B344:
namespace\__store24($l40 + 2664, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B357; }
$t68 = namespace\__loadI32($l14);
namespace\f128(($l40 + 2664) & 0xFFFFFFFF, $t68);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 1;
}
B357:
$l61 = 0;
$l60 = 0;
if ((($l27 === 0))) { goto B371; }
namespace\f73(($l40 + 48) & 0xFFFFFFFF, 0, 0, 0, 16, $l27, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 48));
$l60 = (namespace\__loadI64($l40 + 64));
B371:
namespace\__store24($l40 + 2640, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B384; }
$l61 = (namespace\f69(($l40 + 2640) & 0xFFFFFFFF, 16, 378967519));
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
namespace\f73(($l40 + 24) & 0xFFFFFFFF, 0, 0, 0, 16, $l29, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 24));
$l60 = (namespace\__loadI64($l40 + 40));
B402:
namespace\__store24($l40 + 2616, $l60, 0, $l61);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B415; }
$l61 = (namespace\f69(($l40 + 2616) & 0xFFFFFFFF, 16, 378967519));
namespace\__storeI64($l61 + 8, (namespace\__loadI64($l28 + 8)));
namespace\__storeI64($l61, (namespace\__loadI64($l28)));
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l28 = ($l28 + 16) & 0xFFFFFFFF;
continue 1;
}
B415:
namespace\__storeI328($l40 + 400, 0);
$l61 = (namespace\__loadI32($l1 + 4720));
namespace\__fill($__bloodpdfEngineM, $l56, 0, 144);
namespace\__storeI64($l55 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l55 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l55, (namespace\__loadI64($l3)));
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l54, (namespace\__loadI64($l40 + 2688)));
namespace\__storeI64($l54 + 8, (namespace\__loadI64($l40 + 2696)));
namespace\__storeI64($l54 + 16, (namespace\__loadI64($l40 + 2704)));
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
$l62 = ($l1 + 4712) & 0xFFFFFFFF;
$l60 = (namespace\__loadI64($l40 + 856));
if ((($l60 > 0))) { goto B474; }
if ((($l60 !== -5764607523034234880))) { goto B473; }
B474:
namespace\f115($l49);
B473:
namespace\__zero24($l40 + 928);
namespace\__storeI328($l40 + 1036, 1);
namespace\__storeI64($l40 + 504, (namespace\__loadI64($l40 + 2784)));
namespace\__storeI64($l40 + 512, (namespace\__loadI64($l40 + 2792)));
namespace\__storeI64($l40 + 520, (namespace\__loadI64($l40 + 2800)));
namespace\__storeI64($l40 + 528, (namespace\__loadI64($l40 + 2760)));
namespace\__storeI64($l40 + 536, (namespace\__loadI64($l40 + 2768)));
namespace\__storeI64($l40 + 544, (namespace\__loadI64($l40 + 2776)));
namespace\__storeI64($l40 + 568, (namespace\__loadI64($l40 + 2752)));
namespace\__storeI64($l40 + 560, (namespace\__loadI64($l40 + 2744)));
namespace\__storeI64($l40 + 552, (namespace\__loadI64($l40 + 2736)));
namespace\__storeI32($l40 + 1024, $l18);
namespace\__storeI32($l40 + 1028, $l57);
namespace\__storeI64($l40 + 952, 0);
namespace\__storeI64($l40 + 960, 0);
namespace\__storeI64($l40 + 968, 0);
namespace\__storeI64($l40 + 976, 0);
namespace\__storeI64($l40 + 592, (namespace\__loadI64($l40 + 2728)));
namespace\__storeI64($l40 + 584, (namespace\__loadI64($l40 + 2720)));
namespace\__storeI64($l40 + 576, (namespace\__loadI64($l40 + 2712)));
namespace\__storeI64($l40 + 624, (namespace\__loadI64($l40 + 2664)));
namespace\__storeI64($l40 + 632, (namespace\__loadI64($l40 + 2672)));
namespace\__storeI64($l40 + 640, (namespace\__loadI64($l40 + 2680)));
namespace\__storeI328($l40 + 1041, $l45);
namespace\__storeI32($l40 + 1037, 0);
namespace\__storeI328($l40 + 1042, $l44);
namespace\__storeI328($l40 + 1043, $l43);
namespace\__storeI328($l40 + 1044, $l42);
namespace\__storeF64($l40 + 992, $l20);
namespace\__storeF64($l40 + 984, $l19);
namespace\__storeI64($l40 + 792, (namespace\__loadI64($l40 + 2640)));
namespace\__storeI64($l40 + 800, (namespace\__loadI64($l40 + 2648)));
namespace\__storeI64($l40 + 808, (namespace\__loadI64($l40 + 2656)));
namespace\__storeI64($l40 + 832, (namespace\__loadI64($l40 + 2632)));
namespace\__storeI64($l40 + 824, (namespace\__loadI64($l40 + 2624)));
namespace\__storeI64($l40 + 816, (namespace\__loadI64($l40 + 2616)));
namespace\__storeI32($l40 + 1032, $l59);
namespace\__storeF64($l40 + 1016, $l63);
namespace\__storeF64($l40 + 1008, $l35);
namespace\__storeF64($l40 + 1000, $l34);
$t125 = namespace\f69($l62, 648, 378967519);
namespace\__copy($__bloodpdfEngineM, $t125, ($l40 + 400) & 0xFFFFFFFF, 648);
namespace\__storeF64($l40 + 1384, namespace\__u64tof(((\is_int($v64 = $l47 * 20) ? $v64 : namespace\__mul64($l47, 20)))));
namespace\__storeF64($l40 + 1376, $l34);
namespace\__storeI64($l40 + 1368, 0);
namespace\__storeF64($l40 + 1360, $l63);
namespace\__zero24($l40 + 1048);
F141::run(($l40 + 2504) & 0xFFFFFFFF, 8, ($l40 + 1360) & 0xFFFFFFFF, $l57, 0, $l61, 0, ($l40 + 1048) & 0xFFFFFFFF);
namespace\__storeI328($l40 + 2611, 1);
namespace\__copy($__bloodpdfEngineM, $l0, ($l40 + 2504) & 0xFFFFFFFF, 112);
goto B97;
B191:
$l60 = 0;
namespace\__zero24($l40 + 2480);
if (($l57)) { goto B566; }
$l61 = 0;
if ((($l47 === 0))) { goto B570; }
namespace\f73(($l40 + 264) & 0xFFFFFFFF, 0, 0, 0, 112, $l47, 0, 378967519);
$l61 = (namespace\__loadI32($l40 + 264));
$l60 = (namespace\__loadI64($l40 + 280));
B570:
namespace\__store24($l40 + 2456, $l60, 0, $l61);
$l61 = ($l46 + 28) & 0xFFFFFFFF;
$l64 = 0.0;
$l60 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== $l60))) { goto B589; }
if ((((namespace\__loadI64($l40 + 2496)) === 0))) { goto B592; }
namespace\f80((namespace\__loadI6432U($l40 + 2480)));
B592:
$t134 = namespace\__loadI32($l3);
$t135 = namespace\__loadI64($l3 + 8);
$t136 = namespace\__loadI64($l3 + 16);
F1219::run($t134, $t135, $t136);
namespace\__zero24($l3);
if ((($l41 === 0))) { goto B607; }
$l35 = 0.0;
$l64 = $l64 - $l20;
if (((((int)(($l64 >= (0.0)))) === 0))) { goto B606; }
$l35 = $l64;
if ((($l64 != (0.0)))) { goto B606; }
B607:
$l35 = 0.0;
B606:
namespace\__storeF64($l40 + 1328, $l35);
namespace\__storeF64($l40 + 1320, $l34);
namespace\__storeI64($l40 + 1312, 0);
namespace\__storeF64($l40 + 1304, $l63);
$t140 = namespace\__loadI328U($l3 + 36);
$l61 = (namespace\__loadI32($l3 + 32));
F141::run(($l40 + 2232) & 0xFFFFFFFF, $t140, ($l40 + 1304) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2456) & 0xFFFFFFFF);
$t142 = namespace\__loadI328U($l3 + 24);
F2591::run($l1, $l2, ($l40 + 2232) & 0xFFFFFFFF, $t142, $l61, 0, $l16, $l17, $l20);
if ((((namespace\__loadI648U($l3 + 24)) !== 1))) { goto B630; }
F999::run($l1, $l2, ($l40 + 2232) & 0xFFFFFFFF);
B630:
namespace\__copy($__bloodpdfEngineM, $l0, ($l40 + 2232) & 0xFFFFFFFF, 112);
goto B97;
B589:
$l58 = (\is_int($v64 = $l38 + $l60) ? $v64 : namespace\__add64($l38, $l60));
if (((($l58 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B565; }
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (\ord($__bloodpdfEngineM[$addr]));
namespace\__zero24($l40 + 1336);
F1222::run(($l40 + 2344) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l60, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l63, $l64, ($l40 + 2480) & 0xFFFFFFFF, $l37, $l58, $l39, ($l40 + 1336) & 0xFFFFFFFF);
if (($addr = $l40 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B649; }
namespace\f80((namespace\__loadI6432U($l40 + 1336)));
B649:
if (($addr = $l40 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = ($l57 & 1) ? $l64 : ($l20 + ($l64 + $t150));
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l41 = namespace\__add64($l41, ((($l57 ^ 4294967295)) & 1));
namespace\f145(($l40 + 2456) & 0xFFFFFFFF, ($l40 + 2344) & 0xFFFFFFFF);
continue 1;
}
B566:
$l65 = (namespace\f266($l47, 8, 378967519));
$l66 = (namespace\f266($l47, 1, 378967519));
$l67 = (namespace\f266($l47, 1, 378967519));
namespace\f73(($l40 + 240) & 0xFFFFFFFF, 0, 0, 0, 24, $l47, 0, 378967519);
namespace\__storeI64($l40 + 2216, 0);
namespace\__storeI32($l40 + 2212, 0);
namespace\__storeI64($l40 + 2224, (namespace\__loadI64($l40 + 256)));
namespace\__storeI6432($l40 + 2208, (namespace\__loadI64($l40 + 240)));
namespace\f73(($l40 + 216) & 0xFFFFFFFF, 0, 0, 0, 112, $l47, 0, 378967519);
namespace\__storeI64($l40 + 2192, 0);
namespace\__storeI32($l40 + 2188, 0);
namespace\__storeI64($l40 + 2200, (namespace\__loadI64($l40 + 232)));
namespace\__storeI6432($l40 + 2184, (namespace\__loadI64($l40 + 216)));
$l23 = ($l65 & 0xFFFFFFFF);
$l55 = ($l66 & 0xFFFFFFFF);
$l50 = ($l67 & 0xFFFFFFFF);
$l54 = ($l46 + 60) & 0xFFFFFFFF;
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== $l68))) { goto B701; }
if ((((namespace\__loadI64($l40 + 2496)) === 0))) { goto B704; }
namespace\f80((namespace\__loadI6432U($l40 + 2480)));
B704:
$l15 = 0;
namespace\__zero24($l40 + 2104);
$l10 = (namespace\__loadI32($l40 + 2208));
$l68 = (namespace\__loadI64($l40 + 2216));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l15;
if ((($l47 === $l29))) { goto B700; }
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
if (((($l58 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B741; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B699; }
$t173 = namespace\__loadI64($l28 + 8);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t173 ^ \PHP_INT_MIN)))) { goto B741; }
$l64 = (namespace\__loadF64((((namespace\__loadI32($l28)) + $l57) & 0xFFFFFFFF)));
$l59 = (F247::run(($l40 + 2104) & 0xFFFFFFFF, 32, 378967519));
namespace\__storeF64($l59 + 24, $l64);
namespace\__storeI64($l59 + 16, $l58);
namespace\__storeI64($l59 + 8, (\is_int($v64 = $l58 + $l29) ? $v64 : namespace\__add64($l58, $l29)));
namespace\__storeI64($l59, $l29);
B741:
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l61 = ($l61 + 28) & 0xFFFFFFFF;
$l57 = ($l57 + 112) & 0xFFFFFFFF;
continue 1;
}
break;
}
B701:
$l49 = ($l68 & 0xFFFFFFFF);
$l62 = ($l46 + (($l49 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l62 + 28)) !== 1))) { goto B698; }
$l69 = (\is_int($v64 = $l47 - $l68) ? $v64 : namespace\__sub64($l47, $l68));
$l70 = (namespace\__loadI64($l62 + 8));
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l70))) { goto B780; }
$l61 = ($l58 & 0xFFFFFFFF);
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
$l60 = (namespace\__loadI6416U((((namespace\__loadI32($l62)) + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 22));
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
goto B698;
}
break;
}
B780:
if (((namespace\__loadI328U($l1 + 4999)))) { goto B698; }
namespace\__storeI64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l61 = (namespace\f69(($l40 + 2208) & 0xFFFFFFFF, 24, 378967519));
namespace\__zero24($l61);
goto B697;
B700:
$l69 = (namespace\__loadI64($l40 + 2112));
$l13 = (((1 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : 1;
$l62 = 0;
$l59 = (namespace\__loadI32($l40 + 2104));
$l60 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 !== $l13))) { goto B832; }
$l28 = ($l46 + 28) & 0xFFFFFFFF;
$l25 = ($l46 + 4294967292) & 0xFFFFFFFF;
$l26 = ($l46 + 60) & 0xFFFFFFFF;
$l14 = ($l50 + 1) & 0xFFFFFFFF;
$l8 = ($l23 + 8) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l69))) { goto B851; }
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
if ((($l58 === $l60))) { goto B849; }
if ((($l29 === $l60))) { goto B850; }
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
B851:
if ((((namespace\__loadI64($l40 + 2120)) === 0))) { goto B893; }
namespace\f80($l59);
B893:
namespace\f80($l67 & 4294967295);
namespace\f80($l66 & 4294967295);
$l24 = ($l37 + 8) & 0xFFFFFFFF;
$l25 = ($l1 + 4352) & 0xFFFFFFFF;
$l35 = 0.0;
$l71 = (namespace\__loadI64($l40 + 2224));
$l9 = $l47;
$l11 = 0;
$l67 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = ((($l9 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l9;
$l26 = ($l46 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l68))) { goto B916; }
if ((($l11 !== $l70))) { goto B915; }
namespace\f48(189483759, 1139);
namespace\__trap();
B916:
namespace\f80($l65 & 4294967295);
$t208 = namespace\__loadI32($l3);
$t209 = namespace\__loadI64($l3 + 8);
$t210 = namespace\__loadI64($l3 + 16);
F1219::run($t208, $t209, $t210);
namespace\__zero24($l3);
$l60 = (namespace\__loadI64(0 + 1299352));
$l47 = $l60 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l47 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1)))) | ($l60 & -4294967296));
F1174::run($l10, ($l10) ? ((($l71 === 0)) ? $l68 : 0) : $l68, $l71);
namespace\__storeI6432(0 + 1299352, $l60);
if ((($l67 === 0))) { goto B939; }
$l64 = 0.0;
$l35 = $l35 - $l20;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B938; }
$l64 = $l35;
if ((($l35 != (0.0)))) { goto B938; }
B939:
$l64 = 0.0;
B938:
namespace\__storeF64($l40 + 1208, $l64);
namespace\__storeF64($l40 + 1200, $l34);
namespace\__storeI64($l40 + 1192, 0);
namespace\__storeF64($l40 + 1184, $l63);
$t215 = namespace\__loadI328U($l3 + 36);
$l61 = (namespace\__loadI32($l3 + 32));
F141::run(($l40 + 1456) & 0xFFFFFFFF, $t215, ($l40 + 1184) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2184) & 0xFFFFFFFF);
$t217 = namespace\__loadI328U($l3 + 24);
$t218 = namespace\__loadI328U($l3 + 37);
F2591::run($l1, $l2, ($l40 + 1456) & 0xFFFFFFFF, $t217, $l61, $t218, $l16, $l17, $l20);
if ((((namespace\__loadI648U($l3 + 24)) !== 1))) { goto B963; }
F999::run($l1, $l2, ($l40 + 1456) & 0xFFFFFFFF);
B963:
namespace\__copy($__bloodpdfEngineM, $l0, ($l40 + 1456) & 0xFFFFFFFF, 112);
goto B97;
B915:
if ((($l11 === $l47))) { goto B979; }
$l57 = ($l11 & 0xFFFFFFFF);
$l61 = ($l10 + ((($l57 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l62 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 0;
$l59 = ($l46 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = (namespace\__loadI32($l59 + 24));
if ((($l57 === 4294967295))) { goto B986; }
$t224 = namespace\__loadI64($l1 + 2432);
if ((!(($l57 ^ \PHP_INT_MIN) < ($t224 ^ \PHP_INT_MIN)))) { goto B986; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B986:
$l69 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l15 = (namespace\__loadI64($l61 + 16));
$l27 = (namespace\__loadI64($l61 + 8));
$l8 = (namespace\__loadI32($l61 + 4));
$l28 = (namespace\__loadI32($l61));
$l64 = (namespace\__loadF64($l62));
if ((((namespace\__loadI328U($l59 + 28)) !== 1))) { goto B1010; }
if (((((namespace\__loadI328U($l1 + 4999)) & 1) === 0))) { goto B972; }
B1010:
$l41 = 0;
$l13 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = ((($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l41;
$l61 = ($l41 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ((($l28 + ((($l61 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 107) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l60 = $l41;
if ((($l27 === $l60))) { goto B1026; }
if ((($l58 === $l60))) { goto B978; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l62 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 112) & 0xFFFFFFFF;
if (($l62 & 4)) { continue 1; }
break;
}
$t241 = namespace\__loadI64($l59 + 8);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t241 ^ \PHP_INT_MIN)))) { goto B977; }
$l61 = ((namespace\__loadI32($l59)) + ((($l57 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l40 + 1696, (namespace\__loadI64($l61 + 16)));
namespace\__storeI64($l40 + 1680, (namespace\__loadI64($l61)));
namespace\__storeI64($l40 + 1688, (namespace\__loadI64($l61 + 8)));
namespace\__storeI32($l40 + 1704, (namespace\__loadI32($l61 + 24)));
$t248 = namespace\__loadI6416U($l40 + 1702);
$l60 = (\is_int($v64 = $l11 + $t248) ? $v64 : namespace\__add64($l11, $t248));
$l9 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l47 : $l60;
$l46 = ((namespace\__loadI32($l3)) + 28) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l3 + 8));
$l19 = 0.0;
$l66 = 0;
$l26 = (namespace\__loadI328U($l1 + 4999)) & 1;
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
if ((($l58 === $l60))) { goto B1075; }
if ((($l29 === $l60))) { goto B976; }
$l62 = ($l62 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
if ((((namespace\__loadI328U($l61)) !== 1))) { goto B1084; }
$l61 = ($l61 + 32) & 0xFFFFFFFF;
if ((($l26 === 0))) { continue 1; }
B1084:
break;
}
$l66 = (\is_int($v64 = $l66 + 1) ? $v64 : namespace\__add64($l66, 1));
$t257 = namespace\__loadF64((($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $l19 + $t257;
continue 1;
B1075:
break;
}
$l19 = (((1 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN))) ? ($l19 + ($l20 * (namespace\__u64tof(((\is_int($v64 = $l66 + -1) ? $v64 : namespace\__add64($l66, -1))))))) : $l19;
if ((($l15 !== 0))) { goto B1102; }
namespace\__storeI64($l40 + 1064, 0);
namespace\__storeI64($l40 + 1056, $l13);
$l8 = 0;
namespace\__storeI32($l40 + 1052, 0);
namespace\__storeI32($l40 + 1048, $l28);
namespace\f528(($l40 + 1048) & 0xFFFFFFFF, $l13, $l13, 378967519);
$l15 = (namespace\__loadI64($l40 + 1064));
$l13 = (namespace\__loadI64($l40 + 1056));
$l28 = (namespace\__loadI32($l40 + 1048));
B1102:
F1175::run($l1, $l2, ($l28 + ((($l57 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l40 + 1680) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l19, $l35);
continue 1;
B1026:
break;
}
namespace\__storeI64($l40 + 1064, $l15);
namespace\__storeI64($l40 + 1056, $l13);
namespace\__storeI32($l40 + 1052, $l8);
namespace\__storeI32($l40 + 1048, $l28);
namespace\__storeF64($l40 + 1240, $l64);
namespace\__storeF64($l40 + 1232, $l34);
namespace\__storeF64($l40 + 1224, $l35);
namespace\__storeF64($l40 + 1216, $l63);
F141::run(($l40 + 1568) & 0xFFFFFFFF, 10, ($l40 + 1216) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 1048) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l37)))) { goto B975; }
goto B974;
B979:
namespace\f48(189483759, 1144);
namespace\__trap();
B978:
namespace\f48(189483759, 1309);
namespace\__trap();
B977:
namespace\f48(189483759, 1318);
namespace\__trap();
B976:
namespace\f48(189483759, 1341);
namespace\__trap();
B975:
$l60 = (F143::run(($l40 + 1568) & 0xFFFFFFFF, $l25));
$l41 = (\is_int($v64 = $l38 + $l11) ? $v64 : namespace\__add64($l38, $l11));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1151; }
namespace\f45(189483759, 1420);
namespace\__trap();
B1151:
F1176::run($l48, $l24, $l41, $l4, $l5, $l6, $l7, $l22);
namespace\__storeI328($l40 + 288, 1);
$l41 = (namespace\__loadI64($l1 + 4360));
if ((!(($l60 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B973; }
$l61 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B1166; }
namespace\__store24($l40 + 1048, 0, $l41, $l61);
namespace\f144(($l40 + 1048) & 0xFFFFFFFF, $l41, $l41, 378967519);
$l61 = (namespace\__loadI32($l40 + 1048));
$l41 = (namespace\__loadI64($l40 + 1056));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l40 + 1064)), $l41, $l61);
B1166:
$l61 = ($l61 + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l61)) !== 1))) { goto B1185; }
F791::run($l61);
B1185:
namespace\__copy($__bloodpdfEngineM, $l61, ($l40 + 288) & 0xFFFFFFFF, 112);
B974:
$l61 = (namespace\__loadI32($l59 + 24));
if ((($l61 === 4294967295))) { goto B1194; }
F905::run($l1, ($l40 + 1568) & 0xFFFFFFFF, $l61, $l36);
F999::run($l1, $l2, ($l40 + 1568) & 0xFFFFFFFF);
B1194:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l35 = $l20 + ($l35 + $l64);
namespace\f145(($l40 + 2184) & 0xFFFFFFFF, ($l40 + 1568) & 0xFFFFFFFF);
$l46 = (namespace\__loadI32($l3));
$l9 = (namespace\__loadI64($l3 + 8));
$l11 = $l69;
continue 2;
B973:
namespace\f48(189483759, 1411);
namespace\__trap();
B972:
$l60 = 0;
namespace\__zero24($l40 + 2080);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l27))) { goto B1219; }
$l61 = ($l60 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l40 + 1856) & 0xFFFFFFFF, ($l28 + ((($l61 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, 112);
if ((($l15 !== 0))) { goto B1226; }
F424::run(($l40 + 1856) & 0xFFFFFFFF);
B1226:
$l29 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
namespace\__copy($__bloodpdfEngineM, ($l40 + 1968) & 0xFFFFFFFF, ($l40 + 1856) & 0xFFFFFFFF, 112);
$t282 = namespace\__loadI64($l59 + 8);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t282 ^ \PHP_INT_MIN)))) { goto B1234; }
if (((namespace\__loadI328U($l40 + 2075)) & 4)) { goto B1240; }
$l61 = ((namespace\__loadI32($l59)) + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l40 + 1840, (namespace\__loadI64($l61 + 16)));
namespace\__storeI64($l40 + 1824, (namespace\__loadI64($l61)));
namespace\__storeI64($l40 + 1832, (namespace\__loadI64($l61 + 8)));
namespace\__storeI32($l40 + 1848, (namespace\__loadI32($l61 + 24)));
$t291 = namespace\__loadI6416U($l40 + 1846);
$l60 = (\is_int($v64 = $l11 + $t291) ? $v64 : namespace\__add64($l11, $t291));
if ((!namespace\__ltu64($l69, (((($l60 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l60 : $l47)))) { goto B1239; }
$l41 = ((($l47 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l47 : $l60;
$l64 = 0.0;
$l13 = 0;
$l60 = $l11;
goto B1238;
B1240:
$t293 = namespace\__loadI32($l40 + 2000);
$t294 = namespace\__loadI64($l40 + 2008);
$t295 = namespace\__loadI64($l40 + 2016);
namespace\f442($t293, $t294, $t295);
$l60 = $l29;
continue 1;
B1239:
$t296 = namespace\__loadI32($l40 + 2000);
$t297 = namespace\__loadI64($l40 + 2008);
$t298 = namespace\__loadI64($l40 + 2016);
namespace\f442($t296, $t297, $t298);
$l60 = $l29;
continue 1;
B1238:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = ((($l9 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l9;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l26 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l60))) { goto B1284; }
if ((($l58 === $l60))) { goto B1233; }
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
B1284:
break;
}
if ((((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1308; }
$t305 = ($l13 & 0xFFFFFFFF);
if ($t305 === 0) { goto B1311; } elseif ($t305 === 1) { goto B1307; } else { goto B1311; }
B1311:
$t306 = namespace\__loadI32($l40 + 2000);
$t307 = namespace\__loadI64($l40 + 2008);
$t308 = namespace\__loadI64($l40 + 2016);
namespace\f442($t306, $t307, $t308);
$l60 = $l29;
continue 1;
B1308:
$l64 = $l64 + ($l20 * (namespace\__u64tof(((\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1))))));
B1307:
F1175::run($l1, $l2, ($l40 + 1968) & 0xFFFFFFFF, ($l40 + 1824) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l64, $l35);
namespace\f145(($l40 + 2080) & 0xFFFFFFFF, ($l40 + 1968) & 0xFFFFFFFF);
$l60 = $l29;
continue 1;
B1234:
$t309 = namespace\__loadI32($l40 + 2000);
$t310 = namespace\__loadI64($l40 + 2008);
$t311 = namespace\__loadI64($l40 + 2016);
namespace\f442($t309, $t310, $t311);
$l60 = $l29;
continue 1;
B1233:
break;
}
namespace\f48(189483759, 1217);
namespace\__trap();
B1219:
$l60 = (namespace\__loadI64(0 + 1299352));
$l41 = $l60 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l41 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1)))) | ($l60 & -4294967296));
namespace\f150($l28, ($l28) ? ((($l15 === 0)) ? $l27 : 0) : $l27, $l15);
namespace\__storeI6432(0 + 1299352, $l60);
namespace\__storeI64($l40 + 1272, 0);
namespace\__storeF64($l40 + 1264, $l34);
namespace\__storeF64($l40 + 1256, $l35);
namespace\__storeF64($l40 + 1248, $l63);
F141::run(($l40 + 1712) & 0xFFFFFFFF, 10, ($l40 + 1248) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 2080) & 0xFFFFFFFF);
namespace\f145(($l40 + 2184) & 0xFFFFFFFF, ($l40 + 1712) & 0xFFFFFFFF);
$l11 = $l69;
continue 1;
}
break;
}
B850:
namespace\f48(189483759, 852);
namespace\__trap();
B849:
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
if ((($l27 === $l60))) { goto B1378; }
if ((($l15 === $l60))) { goto B1371; }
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
B1378:
break;
}
if ((($l9 !== 0))) { goto B1401; }
$l72 = 0.0;
$l60 = $l13;
$l19 = 0.0;
goto B1400;
B1401:
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l14 + $l62) & 0xFFFFFFFF;
$l64 = namespace\__fdiv($l35, (namespace\__u64tof($l9)));
$l61 = ($l26 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l8 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l41))) { continue 2; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B846; }
if (((namespace\__loadI328U($l61)))) { goto B1420; }
if ((((namespace\__loadI328U($l57)) !== 1))) { goto B1420; }
$t327 = namespace\__loadF64($l62);
namespace\__storeF64($l62, $l64 + $t327);
B1420:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
B1400:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l62 = ($l60 & 0xFFFFFFFF);
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l60))) { goto B1442; }
if ((($l29 === $l60))) { goto B845; }
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
if (((namespace\__loadI328U($l61)))) { goto B1451; }
$l64 = (namespace\__loadF64($l57));
if ((($l64 > (0.001)))) { goto B1450; }
B1451:
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l62 = ($l62 + 1) & 0xFFFFFFFF;
continue 1;
B1450:
break;
}
$l19 = ((namespace\__loadI328U((($l55 + $l62) & 0xFFFFFFFF)))) ? $l19 : ($l19 + $l64);
$l72 = $l72 + $l64;
continue 1;
B1442:
break;
}
if (((((int)(($l19 > (0.001)))) === 0))) { goto B1474; }
$l60 = (\is_int($v64 = $l58 - $l13) ? $v64 : namespace\__sub64($l58, $l13));
$l41 = (\is_int($v64 = $l29 - $l13) ? $v64 : namespace\__sub64($l29, $l13));
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l55 + $l62) & 0xFFFFFFFF;
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { continue 2; }
if ((($l41 === 0))) { goto B844; }
if (((namespace\__loadI328U($l61)))) { goto B1489; }
if (((namespace\__loadI328U($l57)))) { goto B1489; }
$l64 = (namespace\__loadF64($l62));
if (((((int)(($l64 > (0.001)))) === 0))) { goto B1489; }
namespace\__storeF64($l62, $l64 + ($l35 * (namespace\__fdiv($l64, $l19))));
B1489:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
B1474:
if (((((int)(($l72 <= (0.001)))) === 0))) { goto B1510; }
$l61 = ($l25 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1517; }
$l27 = $l13;
goto B1514;
B1517:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B843; }
$l57 = (namespace\__loadI328U($l61));
$l61 = ($l61 + 4294967264) & 0xFFFFFFFF;
if (($l57)) { continue 1; }
break;
}
B1514:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B842; }
$l61 = ($l27 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28)))) { continue 1; }
$l61 = ($l23 + (($l61 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t352 = namespace\__loadF64($l61);
namespace\__storeF64($l61, $l35 + $t352);
continue 1;
B1510:
$l60 = (\is_int($v64 = $l58 - $l13) ? $v64 : namespace\__sub64($l58, $l13));
$l41 = (\is_int($v64 = $l29 - $l13) ? $v64 : namespace\__sub64($l29, $l13));
$l57 = ($l13 & 0xFFFFFFFF);
$l61 = ($l28 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { continue 2; }
if ((($l41 === 0))) { goto B841; }
if (((namespace\__loadI328U($l61)))) { goto B1556; }
$l64 = (namespace\__loadF64($l57));
if (((((int)(($l64 > (0.001)))) === 0))) { goto B1556; }
namespace\__storeF64($l57, $l64 + ($l35 * (namespace\__fdiv($l64, $l72))));
B1556:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
continue 1;
}
B1371:
break;
}
namespace\f48(189483759, 913);
namespace\__trap();
B846:
namespace\f48(189483759, 945);
namespace\__trap();
B845:
namespace\f48(189483759, 975);
namespace\__trap();
B844:
namespace\f48(189483759, 1021);
namespace\__trap();
B843:
namespace\f48(189483759, 1066);
namespace\__trap();
B842:
namespace\f48(189483759, 1082);
namespace\__trap();
B841:
namespace\f48(189483759, 1103);
namespace\__trap();
B832:
$l27 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l64 = (namespace\__loadF64($l61 + 24));
$l29 = (namespace\__loadI64($l61 + 16));
$l41 = (namespace\__loadI64($l61 + 8));
$l15 = (namespace\__loadI64($l61));
$l57 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l60 === 0))) === 0))) { goto B1610; }
$l60 = 0;
goto B1607;
B1610:
$l61 = ($l59 + $l57) & 0xFFFFFFFF;
$l58 = (namespace\__loadI64((($l61 + 8) & 0xFFFFFFFF)));
if (((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1616; }
if ((($l58 !== $l41))) { goto B1607; }
$t367 = namespace\__loadI64((($l61 + 16) & 0xFFFFFFFF));
if ((!(($l29 ^ \PHP_INT_MIN) < ($t367 ^ \PHP_INT_MIN)))) { goto B1607; }
B1616:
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
B1607:
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l61 + 24, $l64);
namespace\__storeI64($l61 + 16, $l29);
namespace\__storeI64($l61 + 8, $l41);
namespace\__storeI64($l61, $l15);
$l62 = ($l62 + 32) & 0xFFFFFFFF;
$l60 = $l27;
continue 1;
}
B699:
namespace\f48(189483759, 745);
namespace\__trap();
B698:
$l60 = (\is_int($v64 = $l38 + $l68) ? $v64 : namespace\__add64($l38, $l68));
if (((($l60 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B694; }
namespace\__zero24($l40 + 1280);
F1173::run(($l40 + 2152) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l68, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, 1, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l35, $l36, ($l40 + 2480) & 0xFFFFFFFF, $l37, $l60, $l39, ($l40 + 1280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l40 + 1296)) === 0))) { goto B1661; }
namespace\f80((namespace\__loadI6432U($l40 + 1280)));
B1661:
$l64 = (namespace\__loadF64($l40 + 2176));
$t378 = namespace\__loadI328U($l1 + 4999);
$t379 = namespace\__loadI328U($l62 + 28);
namespace\__storeF64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($t379) ? (($t378 & 1) ? $l64 : (0.0)) : $l64);
namespace\__storeI64($l40 + 2144, (namespace\__loadI64($l40 + 2168)));
namespace\__storeI64($l40 + 2136, (namespace\__loadI64($l40 + 2160)));
namespace\__storeI64($l40 + 2128, (namespace\__loadI64($l40 + 2152)));
namespace\__storeI64($l40 + 2152, 0);
namespace\__storeI64($l40 + 2160, 0);
namespace\__storeI64($l40 + 2168, 0);
$l57 = (namespace\__loadI32($l62 + 24));
if ((($l57 === 4294967295))) { goto B1682; }
$l61 = 0;
$t385 = namespace\__loadI64($l1 + 2432);
if ((!(($l57 ^ \PHP_INT_MIN) < ($t385 ^ \PHP_INT_MIN)))) { goto B1688; }
$l61 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1688:
$t389 = namespace\__loadI64($l1 + 736);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t389 ^ \PHP_INT_MIN)))) { goto B693; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + ((($l61 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512)) !== 1))) { goto B1682; }
namespace\__storeI328((($l55 + $l49) & 0xFFFFFFFF), 1);
B1682:
$l12 = ($l50 + $l49) & 0xFFFFFFFF;
$l49 = ($l55 + $l49) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l47 - $l68) ? $v64 : namespace\__sub64($l47, $l68));
$l60 = (namespace\__loadI64($l62 + 8));
$l61 = 25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1711; }
$l57 = ((namespace\__loadI32($l62)) + $l61) & 0xFFFFFFFF;
$l58 = (namespace\__loadI6416U((($l57 + 4294967293) & 0xFFFFFFFF)));
if ((namespace\__ltu64((((($l41 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? $l41 : $l58), 2))) { goto B1717; }
namespace\__storeI328($l12, 1);
goto B1716;
B1717:
if (((namespace\__loadI328U($l57)) & 1)) { goto B1716; }
$l59 = 0;
$t401 = namespace\__loadI64($l1 + 2432);
$l57 = (namespace\__loadI32((($l57 + 4294967271) & 0xFFFFFFFF)));
if ((!(($l57 ^ \PHP_INT_MIN) < ($t401 ^ \PHP_INT_MIN)))) { goto B1731; }
$l59 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1731:
$t406 = namespace\__loadI64($l1 + 736);
if ((!(($l59 ^ \PHP_INT_MIN) < ($t406 ^ \PHP_INT_MIN)))) { goto B692; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + ((($l59 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512)) !== 1))) { goto B1716; }
namespace\__storeI328($l49, 1);
B1716:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l61 = ($l61 + 28) & 0xFFFFFFFF;
continue 1;
}
B1711:
$l61 = (namespace\f69(($l40 + 2208) & 0xFFFFFFFF, 24, 378967519));
namespace\__storeI64($l61 + 16, (namespace\__loadI64($l40 + 2144)));
namespace\__storeI64($l61 + 8, (namespace\__loadI64($l40 + 2136)));
namespace\__storeI64($l61, (namespace\__loadI64($l40 + 2128)));
B697:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l54 = ($l54 + 32) & 0xFFFFFFFF;
continue 1;
}
B694:
namespace\f45(189483759, 595);
namespace\__trap();
B693:
namespace\f48(189483759, 620);
namespace\__trap();
B692:
namespace\f48(189483759, 676);
namespace\__trap();
B565:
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
$__bloodpdfEngineG0 = ($l40 + 2832) & 0xFFFFFFFF;
}
}
