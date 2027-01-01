<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1140 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 7728) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((((namespace\__loadI64($l0 + 2864)) === 0))) { goto B46; }
$l5 = 0;
$l6 = (namespace\__loadI64($l0 + 4696));
$l7 = (namespace\__loadI32($l0 + 2856));
$t4 = namespace\__loadI64($l7 + 2560);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B46; }
$l5 = (namespace\__loadI64((((((namespace\__loadI32($l7 + 2552)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF)));
B46:
$l8 = ($l0 + 2616) & 0xFFFFFFFF;
$l9 = ($l0 + 1896) & 0xFFFFFFFF;
$l10 = ($l0 + 2144) & 0xFFFFFFFF;
$l11 = ($l0 + 1304) & 0xFFFFFFFF;
$l12 = ($l0 + 4748) & 0xFFFFFFFF;
$l13 = ($l0 + 4744) & 0xFFFFFFFF;
$l14 = ($l0 + 4740) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B71; }
if ((((namespace\__loadI64($l1 + 8)) === 0))) { goto B77; }
$l6 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
$l16 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 8, 0);
$l17 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l4 + 24, $l17);
namespace\__storeI64($l4 + 16, $l16);
namespace\__storeI64($l4 + 8, $l6);
goto B76;
B77:
$l6 = (namespace\__loadI64($l0 + 4688));
$l7 = (namespace\__loadI328U($l0 + 4756));
$l18 = (namespace\__loadI328U($l0 + 3270));
$l19 = (namespace\f482($l0));
$t18 = namespace\__loadI64($l0 + 4696);
$t19 = namespace\__loadF64($l0 + 4616);
$t20 = namespace\__loadF64($l0 + 4640);
F1134::run(($l4 + 8) & 0xFFFFFFFF, $l0, $t18, $l15, $l19, $t19, $t20, ((int)(($l6 !== 0))) | (($l18 | $l7) ^ 1), $l2, $l3);
B76:
$l20 = (namespace\__loadI64($l4 + 24));
$l21 = (namespace\__loadI32($l4 + 8));
$l22 = (namespace\__loadI64($l4 + 16));
if ((($l22 !== 0))) { goto B112; }
namespace\f154($l21, 0, $l20);
$t25 = namespace\__loadI32($l1);
$t26 = namespace\__loadI64($l1 + 8);
$t27 = namespace\__loadI64($l1 + 16);
namespace\f154($t25, $t26, $t27);
$t28 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$t30 = F1139::run($l0, $l2, (($l6 === 0)) ? 1299072 : $t28, $l6);
goto B70;
B112:
$t31 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$l23 = (F1139::run($l0, $l2, (($l6 === 0)) ? 1299072 : $t31, $l6));
$l24 = ($l23 ^ 4294967295) & 1;
$l25 = (\is_int($v64 = $l22 + $l15) ? $v64 : namespace\__add64($l22, $l15));
$l26 = 0;
$l27 = 0;
$l28 = $l22;
$l29 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l27 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B143; }
$l15 = $l25;
goto B142;
B143:
$l30 = (\is_int($v64 = $l27 + $l15) ? $v64 : namespace\__add64($l27, $l15));
if (((((int)(((namespace\__loadI64($l0 + 2864)) === 0))) === 0))) { goto B151; }
$l31 = 1;
goto B150;
B151:
$t37 = namespace\__loadI32($l0 + 2856);
$t38 = namespace\__loadI64($l0 + 4696);
$l31 = (F1133::run($t37, $t38, $l30));
B150:
$l6 = (\is_int($v64 = $l22 - $l27) ? $v64 : namespace\__sub64($l22, $l27));
$l32 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
$l33 = ((($l31 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l31 : $l29;
$l18 = ($l21 + 40) & 0xFFFFFFFF;
$l19 = 0.0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ($l18 + (namespace\__mul32((($l26 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l16;
if ((($l33 === $l6))) { goto B182; }
if ((!namespace\__ltu64(((\is_int($v64 = $l27 + $l6) ? $v64 : namespace\__add64($l27, $l6))), $l28))) { goto B178; }
$l34 = (namespace\__loadF64((($l7 + 4294967280) & 0xFFFFFFFF)));
if ((($l34 > (0.0)))) { goto B190; }
$l16 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l17 = (namespace\__loadI64($l7));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
if ((($l17 === 0))) { continue 1; }
B190:
break;
}
$l16 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t46 = namespace\__loadF64($l0 + 4616);
$l19 = ($l19 + $l34) + $t46;
continue 1;
B182:
break;
}
$l6 = (\is_int($v64 = $l32 + $l27) ? $v64 : namespace\__add64($l32, $l27));
$l7 = ((($l21 + (namespace\__mul32((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B213; }
$t48 = F471::run($l0);
if (((((int)(($l19 <= ($t48 + (0.02))))) === 0))) { goto B213; }
$l16 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B177; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B176; }
$l17 = (namespace\__loadI64($l0 + 1568));
$l18 = (namespace\__loadI32((((($l21 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF)));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B175; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B174; }
$l35 = (namespace\__loadI32($l7));
if ((!(($l35 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B173; }
$l36 = (namespace\__loadI32($l0 + 1560));
if (((((namespace\__loadI328U((((($l36 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF))) & 255) === 2))) { goto B238; }
if ((((namespace\__loadI328U((((($l36 + ((($l35 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF))) !== 2))) { goto B213; }
B238:
$l34 = (namespace\__loadF64((($l7 + 4294967236) & 0xFFFFFFFF)));
if ((($l34 > (0.0)))) { goto B249; }
if ((((namespace\__loadI64((($l7 + 4294967252) & 0xFFFFFFFF))) === 0))) { goto B248; }
B249:
$t67 = namespace\__loadF64($l0 + 4616);
$l19 = ($l19 + $l34) + $t67;
B248:
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B213:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B172; }
F691::run(($l4 + 4048) & 0xFFFFFFFF, 10, 0);
if ((($l20 !== 0))) { goto B269; }
namespace\__store24($l4 + 240, 0, $l28, $l21);
namespace\f539(($l4 + 240) & 0xFFFFFFFF, $l28, $l28, 2528185329);
$l20 = (namespace\__loadI64($l4 + 256));
$l28 = (namespace\__loadI64($l4 + 248));
$l21 = (namespace\__loadI32($l4 + 240));
B269:
$l7 = ($l21 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, $l7, 104);
namespace\__copy($__bloodpdfEngineM, $l7, ($l4 + 4048) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, ($l4 + 136) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, 104);
F1138::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l12, $l14, $l13);
$t73 = namespace\__loadI64($l0 + 1568);
$l7 = (namespace\__loadI32($l4 + 220));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t73 ^ \PHP_INT_MIN)))) { goto B171; }
$l7 = ((namespace\__loadI32($l0 + 1560)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI328U($l7 + 3083));
$l37 = (namespace\__loadI328U($l7 + 3082));
$l7 = (F484::run($l37));
$l34 = (namespace\__loadF64($l4 + 160));
$l18 = (int)(($l34 <= (0.0)));
$l35 = (int)(((namespace\__loadI64($l4 + 176)) === 0));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B170; }
$t83 = F471::run($l0);
if (((((int)(($l19 <= ($t83 + (0.02))))) === 0))) { goto B170; }
goto B169;
B178:
namespace\f48(1264092664, 130);
namespace\__trap();
B177:
namespace\f45(1264092664, 188);
namespace\__trap();
B176:
namespace\f48(1264092664, 185);
namespace\__trap();
B175:
namespace\f48(1264092664, 178);
namespace\__trap();
B174:
namespace\f48(1264092664, 199);
namespace\__trap();
B173:
namespace\f48(1264092664, 192);
namespace\__trap();
B172:
namespace\f48(1264092664, 253);
namespace\__trap();
B171:
namespace\f48(1264092664, 273);
namespace\__trap();
B170:
$t85 = namespace\__loadF64($l0 + 4616);
$l19 = $l34 + $t85;
B169:
$l18 = $l18 & $l35;
$l34 = 0.0;
if ((((namespace\__loadI328U($l0 + 3268)) !== 1))) { goto B343; }
if ((((namespace\__loadF64($l0 + 4640)) != (0.0)))) { goto B343; }
$l34 = 0.0;
if (((((int)(((namespace\f482($l0)) > (0.0)))) === 0))) { goto B343; }
$l34 = (namespace\__loadF64($l0 + 4616));
B343:
$l35 = $l7;
if (($l18)) { goto B358; }
$l35 = $l7;
$t94 = namespace\__loadF64($l0 + 4640);
$t95 = namespace\f482($l0);
if ((((($l19 - $l34) + $t94) <= ($t95 + (0.02))))) { goto B358; }
$l35 = 1;
B358:
if (((($l35 & 1) === 0))) { goto B380; }
$l6 = (namespace\__loadI64($l0 + 4688));
$l38 = (int)(($l6 !== 0));
$t99 = namespace\__loadI328U($l0 + 3270);
$t100 = namespace\__loadI328U($l0 + 4756);
if ((((($l38 | (($t99 | $t100) ^ 1)) & 1) === 0))) { goto B380; }
$l35 = 0;
if ((((namespace\__loadI328U($l0 + 4752)) !== 1))) { goto B391; }
$t104 = namespace\__loadF64($l0 + 4624);
$l35 = $l38 | ((int)(($t104 > (0.0))));
B391:
$t105 = namespace\__loadI328U($l0 + 4754);
F820::run($l0, ($l4 + 136) & 0xFFFFFFFF, $t105, $l6, $l35);
$t106 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$l7 = (F1151::run($l0, ($l7 & 1) ? $l37 : 0, $l35, $l24, ($l23 & 1) ? 0 : $l30, $l2, (($l6 === 0)) ? 1299072 : $t106, $l6));
namespace\__storeI328($l0 + 4756, 1);
if (((($l7 & 1) === 0))) { goto B380; }
if ((((1 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B373; }
if ((namespace\__ltu64(((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1))), $l22))) { goto B373; }
$l16 = (namespace\__loadI64($l0 + 2864));
if ((($l16 === 0))) { goto B379; }
$l6 = (namespace\__loadI64($l0 + 4696));
$l7 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B420; }
namespace\__store24($l4 + 4048, 0, $l16, $l7);
F744::run(($l4 + 4048) & 0xFFFFFFFF, $l16, $l16, 3258723903);
$l7 = (namespace\__loadI32($l4 + 4048));
$l16 = (namespace\__loadI64($l4 + 4056));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l4 + 4064)), $l16, $l7);
B420:
F745::run(($l4 + 4048) & 0xFFFFFFFF, $l7, $l11, $l10, $l9, $l8, $l3, 1);
namespace\__zero24($l4 + 3920);
F1142::run(($l4 + 3944) & 0xFFFFFFFF, ($l4 + 4048) & 0xFFFFFFFF, $l7, $l6, $l30, $l2, ($l4 + 3920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 3936)) === 0))) { goto B444; }
namespace\f85((namespace\__loadI6432U($l4 + 3920)));
B444:
if (((($l30 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B451; }
$l16 = (namespace\__loadI64($l7 + 2560));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B375; }
$l35 = (namespace\__loadI32($l7 + 2552));
$l37 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 584);
if (((namespace\__loadI328U((((($l35 + $l37) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF))))) { goto B451; }
$l6 = (\is_int($v64 = $l30 + -2) ? $v64 : namespace\__add64($l30, -2));
if ((((namespace\__loadI64($l7 + 2568)) !== 0))) { goto B465; }
namespace\__store24($l4 + 240, 0, $l16, $l35);
F957::run(($l4 + 240) & 0xFFFFFFFF, $l16, $l16, 1187237217);
$l35 = (namespace\__loadI32($l4 + 240));
$l16 = (namespace\__loadI64($l4 + 248));
namespace\__store24($l7 + 2552, (namespace\__loadI64($l4 + 256)), $l16, $l35);
B465:
$l35 = ($l35 + $l37) & 0xFFFFFFFF;
$l39 = ($l35 + 88) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l39));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B374; }
$l40 = ($l35 + 80) & 0xFFFFFFFF;
$l38 = (namespace\__loadI32($l40));
$l41 = ($l35 + 96) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l41)) !== 0))) { goto B493; }
namespace\__store24($l4 + 240, 0, $l16, $l38);
F1149::run(($l4 + 240) & 0xFFFFFFFF, $l16, $l16, 1187237217);
$l38 = (namespace\__loadI32($l4 + 240));
$l16 = (namespace\__loadI64($l4 + 248));
namespace\__storeI64($l41, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l39, $l16);
namespace\__storeI32((($l35 + 84) & 0xFFFFFFFF), 0);
namespace\__storeI32($l40, $l38);
B493:
$l35 = ($l38 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l35 + 16)) === 0))) { goto B513; }
namespace\f85((namespace\__loadI6432U($l35)));
B513:
namespace\__zero24($l35);
namespace\__storeI64((((((namespace\__loadI32($l7 + 2552)) + $l37) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF), (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1)));
B451:
namespace\__copy($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, ($l4 + 4048) & 0xFFFFFFFF, 3680);
F749::run(($l4 + 240) & 0xFFFFFFFF, $l7, $l11, $l10, $l9, $l8, $l3, $l2);
namespace\__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF, 104);
$t147 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$t149 = F1139::run($l0, $l2, (($l6 === 0)) ? 1299072 : $t147, $l6);
$t150 = namespace\__loadI32($l4 + 168);
$t151 = namespace\__loadI64($l4 + 176);
$t152 = namespace\__loadI64($l4 + 184);
namespace\f538($t150, $t151, $t152);
namespace\__copy($__bloodpdfEngineM, ($l4 + 136) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 104);
F1138::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l12, $l14, $l13);
B380:
if (($l18)) { goto B372; }
$t154 = namespace\__loadI328U($l0 + 4755);
$t155 = namespace\__loadI64($l0 + 4688);
$t156 = namespace\__loadI328U($l0 + 4754);
$t157 = namespace\__loadF64($l0 + 4624);
F823::run($l0, ($l4 + 136) & 0xFFFFFFFF, $t154, $t155, $t156, $t157);
$l19 = (namespace\f482($l0));
if ((((namespace\__loadI328U($l0 + 3268)) === 0))) { goto B376; }
$t161 = namespace\__loadF64($l0 + 4640);
$l19 = $l19 - $t161;
$l6 = (namespace\__loadI64($l4 + 176));
if (((((int)(($l6 === 0))) === 0))) { goto B378; }
$l7 = 1299072;
goto B377;
B379:
$t164 = namespace\__loadI32($l4 + 168);
$t165 = namespace\__loadI64($l4 + 176);
$t166 = namespace\__loadI64($l4 + 184);
namespace\f538($t164, $t165, $t166);
goto B141;
B378:
$l7 = (namespace\__loadI32($l4 + 168));
if ((((namespace\__loadI64($l4 + 184)) !== 0))) { goto B377; }
namespace\__store24($l4 + 240, 0, $l6, $l7);
namespace\f539(($l4 + 240) & 0xFFFFFFFF, $l6, $l6, 2528185329);
namespace\__storeI32($l4 + 172, 0);
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 248)));
$l7 = (namespace\__loadI32($l4 + 240));
namespace\__storeI32($l4 + 168, $l7);
B377:
$l19 = $l19 + (0.02);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B376; }
if (((((int)(((namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF))) > $l19))) === 0))) { goto B592; }
$l34 = (namespace\__loadF64($l7));
$l42 = (namespace\__loadF64($l7 + 8));
$l43 = (namespace\__loadF64($l7 + 16));
$l44 = (namespace\__loadF64($l7 + 24));
F822::run($l0, $l7, $l2);
namespace\__storeF64($l7 + 24, $l44);
namespace\__storeF64($l7 + 16, $l43);
namespace\__storeF64($l7 + 8, $l42);
namespace\__storeF64($l7, $l34);
B592:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
B376:
$l37 = (namespace\__loadI32($l0 + 3224));
$t181 = F614::run($l0);
$t182 = namespace\__loadF64($l0 + 4584);
$t183 = namespace\__loadF64($l0 + 4592);
$l19 = ($t181 + $t182) + $t183;
$t184 = F476::run($l0);
$t185 = namespace\__loadF64($l0 + 3144);
$l42 = (namespace\__loadF64($l4 + 144));
$l34 = ($t184 + $t185) - $l42;
if ((((namespace\__loadI32($l4 + 228)) !== 4294967295))) { goto B628; }
if (((namespace\__loadI3216U($l4 + 236)) & 65535)) { goto B628; }
$l18 = (namespace\__loadI32($l4 + 168));
$l7 = ($l18 + 92) & 0xFFFFFFFF;
$l6 = -1;
$l33 = (namespace\__loadI64($l4 + 176));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l33 === $l6))) { goto B627; }
if ((((namespace\__loadI32($l7)) !== 4294967295))) { goto B628; }
$l35 = ($l7 + 4294967244) & 0xFFFFFFFF;
$l7 = ($l7 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l35)) === 0))) { continue 1; }
break;
}
B628:
F615::run(($l4 + 136) & 0xFFFFFFFF, $l19, $l34, $l9, $l8);
F616::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l37);
goto B626;
B627:
namespace\__storeF64($l4 + 144, $l34 + $l42);
$t198 = namespace\__loadF64($l4 + 136);
namespace\__storeF64($l4 + 136, $l19 + $t198);
$l17 = 0;
$l38 = (namespace\__loadI32($l4 + 172));
$l32 = (namespace\__loadI64($l4 + 184));
$l31 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l33))) { goto B670; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B371; }
$l35 = namespace\__mul32((($l17 & 0xFFFFFFFF)), 104);
$l7 = ($l18 + $l35) & 0xFFFFFFFF;
$t203 = namespace\__loadF64($l7 + 8);
$l42 = $l34 + $t203;
$t204 = namespace\__loadF64($l7);
$l43 = $l19 + $t204;
$l44 = (namespace\__loadF64($l7 + 24));
$l45 = (namespace\__loadF64($l7 + 16));
if ((($l32 !== 0))) { goto B687; }
namespace\__storeI64($l4 + 256, 0);
namespace\__storeI64($l4 + 248, $l31);
$l38 = 0;
namespace\__storeI32($l4 + 244, 0);
namespace\__storeI32($l4 + 240, $l18);
namespace\f539(($l4 + 240) & 0xFFFFFFFF, $l31, $l31, 2528185329);
$l32 = (namespace\__loadI64($l4 + 256));
$l31 = (namespace\__loadI64($l4 + 248));
$l18 = (namespace\__loadI32($l4 + 240));
B687:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l7 = ($l18 + $l35) & 0xFFFFFFFF;
namespace\__storeF64($l7 + 24, $l44);
namespace\__storeF64($l7 + 16, $l45);
namespace\__storeF64($l7 + 8, $l42);
namespace\__storeF64($l7, $l43);
$l6 = (namespace\__loadI6416U($l7 + 100));
$l16 = (namespace\__loadI6432U($l7 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { continue 2; }
F686::run($l9, $l16, $l19, $l34);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
break;
}
B670:
namespace\__storeI64($l4 + 184, $l32);
namespace\__storeI64($l4 + 176, $l31);
namespace\__storeI32($l4 + 168, $l18);
namespace\__storeI32($l4 + 172, $l38);
B626:
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B370; }
$l19 = (namespace\__loadF64($l4 + 160));
$l7 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B738; }
namespace\__store24($l4 + 240, 0, $l6, $l7);
F618::run(($l4 + 240) & 0xFFFFFFFF, $l6, $l6, 2528185329);
$l7 = (namespace\__loadI32($l4 + 240));
$l6 = (namespace\__loadI64($l4 + 248));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 256)), $l6, $l7);
B738:
namespace\f474(((($l7 + ((($l37 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3270, 0);
$t223 = namespace\__loadF64($l0 + 3144);
$l34 = (namespace\__loadF64($l0 + 4616));
namespace\__storeF64($l0 + 3144, ($l19 + $t223) + $l34);
$t225 = namespace\__loadF64($l0 + 4720);
namespace\__storeF64($l0 + 4720, $l34 + ($l19 + $t225));
$t226 = namespace\__loadI64($l0 + 4688);
$l6 = (\is_int($v64 = $t226 + 1) ? $v64 : namespace\__add64($t226, 1));
if ((($l6 === 0))) { goto B369; }
namespace\__storeI64($l0 + 4688, $l6);
goto B368;
B375:
namespace\f48(593618608, 24);
namespace\__trap();
B374:
namespace\f48(593618608, 30);
namespace\__trap();
B373:
$t228 = namespace\__loadI32($l4 + 168);
$t229 = namespace\__loadI64($l4 + 176);
$t230 = namespace\__loadI64($l4 + 184);
namespace\f538($t228, $t229, $t230);
$l15 = $l30;
goto B142;
B372:
$t231 = namespace\__loadI32($l4 + 168);
$t232 = namespace\__loadI64($l4 + 176);
$t233 = namespace\__loadI64($l4 + 184);
namespace\f538($t231, $t232, $t233);
goto B368;
B371:
namespace\f48(1264092664, 633);
namespace\__trap();
B370:
namespace\f48(1264092664, 704);
namespace\__trap();
B369:
namespace\f45(1264092664, 742);
namespace\__trap();
B368:
if (((((F484::run($l36)) & 1) === 0))) { goto B141; }
$t236 = namespace\__loadI328U($l0 + 4752);
$t237 = namespace\__loadI64($l0 + 4688);
$l16 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$t238 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
if (((((F1151::run($l0, $l36, $t236 & ((int)(($t237 !== 0))), 1, $l16, $l2, (($l6 === 0)) ? 1299072 : $t238, $l6)) & 1) === 0))) { goto B141; }
if ((!namespace\__ltu64(((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1))), $l22))) { goto B141; }
$l15 = $l16;
B142:
namespace\f154($l21, $l28, $l20);
continue 2;
B141:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
continue 1;
}
break;
}
B71:
$t243 = namespace\__loadI32($l1);
$t244 = namespace\__loadI64($l1 + 8);
$t245 = namespace\__loadI64($l1 + 16);
namespace\f154($t243, $t244, $t245);
B70:
$__bloodpdfEngineG0 = ($l4 + 7728) & 0xFFFFFFFF;
}
}
