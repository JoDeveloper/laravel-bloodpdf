<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1183 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 10496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
if ((((namespace\__loadI64($l0 + 3088)) === 0))) { goto B48; }
$l6 = 0;
$l7 = (namespace\__loadI64($l0 + 4976));
$l8 = (namespace\__loadI32($l0 + 3080));
$t4 = namespace\__loadI64($l8 + 2584);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B48; }
$l6 = (namespace\__loadI64((((namespace\__loadI32($l8 + 2576)) + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 648))) & 0xFFFFFFFF) + 88));
B48:
namespace\__copy($__bloodpdfEngineM, ($l5 + 280) & 0xFFFFFFFF, $l2, 48);
if ((((namespace\__loadI64($l1 + 8)) !== 0))) { goto B65; }
$t10 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
$t12 = F1184::run($l0, $l3, (($l7 === 0)) ? 1299584 : $t10, $l7);
B65:
$l9 = ($l0 + 2840) & 0xFFFFFFFF;
$l10 = ($l0 + 1944) & 0xFFFFFFFF;
$l11 = ($l0 + 2192) & 0xFFFFFFFF;
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
$l13 = ($l0 + 5028) & 0xFFFFFFFF;
$l14 = ($l0 + 5024) & 0xFFFFFFFF;
$l15 = ($l0 + 5020) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = $l16;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B87; }
if (((namespace\__loadI328U($l0 + 3495)))) { goto B91; }
$t16 = namespace\__loadF64($l0 + 4904);
$t17 = namespace\__loadI64($l0 + 4656);
$t18 = namespace\__loadF64($l0 + 4896);
$t19 = namespace\__loadF64($l0 + 4920);
$l18 = (F1181::run($l0, $t16, $t17, $t18, $t19));
if ((((namespace\__loadI64($l1 + 8)) === 0))) { goto B102; }
$l7 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
$l19 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 8, 0);
$l20 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l5 + 16, $l20);
namespace\__storeI64($l5 + 8, $l19);
namespace\__storeI64($l5, $l7);
goto B101;
B102:
if ((((namespace\__loadI64($l0 + 4968)) === 0))) { goto B121; }
$l8 = 1;
goto B120;
B121:
if ((((namespace\__loadI328U($l0 + 3494)) === 0))) { goto B128; }
$l8 = 0;
goto B120;
B128:
$l8 = (namespace\__loadI328U($l0 + 5038)) ^ 1;
B120:
$t31 = namespace\f440($l0);
$l21 = (namespace\__loadF64($l0 + 4896));
$l22 = (namespace\__loadF64($l0 + 4920));
$t34 = namespace\__loadI328U($l0 + 3492);
$l23 = $t31 - (($t34) ? (0.0) : ((($l22 > (0.0))) ? (0.0) : $l21));
if ((((namespace\__loadI64($l0 + 3088)) === 0))) { goto B145; }
$l2 = (namespace\__loadI32($l0 + 3080));
namespace\__storeI32($l5 + 320, (namespace\__loadI32($l2 + 2840)));
namespace\__storeI64($l5 + 312, (namespace\__loadI64($l2 + 2832)));
namespace\__storeI64($l5 + 304, (namespace\__loadI64($l2 + 2728)));
namespace\__storeI64($l5 + 296, (namespace\__loadI64($l2 + 2704)));
namespace\__storeI64($l5 + 288, (namespace\__loadI64($l2 + 2680)));
namespace\__storeI64($l5 + 280, (namespace\__loadI64($l2 + 2656)));
B145:
$t44 = namespace\__loadI64($l0 + 4976);
F1168::run($l5, $l0, $t44, $l17, $l23, $l21, $l22, $l18, $l8, $l3, $l4);
B101:
$l24 = (namespace\__loadI64($l5 + 16));
$l25 = (namespace\__loadI32($l5));
$l26 = (namespace\__loadI64($l5 + 8));
if ((($l26 !== 0))) { goto B171; }
namespace\f150($l25, 0, $l24);
$t49 = namespace\__loadI32($l1);
$t50 = namespace\__loadI64($l1 + 8);
$t51 = namespace\__loadI64($l1 + 16);
namespace\f150($t49, $t50, $t51);
$t52 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
$t54 = F1184::run($l0, $l3, (($l7 === 0)) ? 1299584 : $t52, $l7);
goto B86;
B171:
if (((((int)(((namespace\__loadI64($l0 + 3088)) === 0))) === 0))) { goto B188; }
$l27 = 0.0;
goto B187;
B188:
$t57 = namespace\__loadI32($l0 + 3080);
$t58 = namespace\__loadI64($l0 + 4976);
$l27 = (F1185::run($t57, $t58));
B187:
$l28 = (\is_int($v64 = $l26 + $l17) ? $v64 : namespace\__add64($l26, $l17));
$l29 = 0;
$l30 = 0;
$l31 = $l26;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = ((($l26 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l30 : $l26;
$l34 = (\is_int($v64 = $l17 + $l30) ? $v64 : namespace\__add64($l17, $l30));
$l35 = (\is_int($v64 = $l26 - $l30) ? $v64 : namespace\__sub64($l26, $l30));
$l36 = ($l29 ^ 4294967295) & 1;
$l37 = ($l30 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l33))) { goto B85; }
if (((namespace\__loadI328U($l0 + 3495)) & 1)) { goto B85; }
$l16 = (\is_int($v64 = $l30 + $l17) ? $v64 : namespace\__add64($l30, $l17));
$l38 = (F1186::run($l0, $l16));
$l39 = ((($l38 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l38 : $l35;
$l7 = (\is_int($v64 = $l26 - $l30) ? $v64 : namespace\__sub64($l26, $l30));
$l40 = ((($l7 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN))) ? $l7 : $l38;
$l8 = ($l25 + 40) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l0 + 4896));
$l23 = 0.0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l8 + (namespace\__mul32((($l37 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l19;
if ((($l39 === $l7))) { goto B254; }
if ((!namespace\__ltu64(((\is_int($v64 = $l30 + $l7) ? $v64 : namespace\__add64($l30, $l7))), $l31))) { goto B250; }
$l21 = (namespace\__loadF64((($l2 + 4294967280) & 0xFFFFFFFF)));
if ((($l21 > (0.0)))) { goto B262; }
$l19 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l20 = (namespace\__loadI64($l2));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
if ((($l20 === 0))) { continue 1; }
B262:
break;
}
$l19 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l23 = ($l23 + $l21) + $l22;
continue 1;
B254:
break;
}
$l41 = 0;
if (((namespace\__loadI328U($l0 + 5032)))) { goto B283; }
if (((((int)(((namespace\__loadI64($l0 + 4968)) === 0))) === 0))) { goto B287; }
$l41 = 1;
goto B283;
B287:
if (((($l30 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B294; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B249; }
$t77 = namespace\__loadI64($l0 + 1592);
$l2 = (namespace\__loadI32((($l25 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t77 ^ \PHP_INT_MIN)))) { goto B248; }
$l41 = 1;
$t80 = namespace\__loadI328U($l0 + 5033);
$t82 = namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3106);
if (((((F821::run($t80, $t82)) & 1) === 0))) { goto B283; }
B294:
$l41 = 0;
B283:
$l7 = (\is_int($v64 = $l30 + $l38) ? $v64 : namespace\__add64($l30, $l38));
if (((($l7 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B247; }
$l32 = ((($l32 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l32;
$l20 = (\is_int($v64 = $l39 + $l34) ? $v64 : namespace\__add64($l39, $l34));
$l2 = namespace\__mul32((($l37 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF), 112);
$l42 = (\is_int($v64 = $l40 + $l30) ? $v64 : namespace\__add64($l40, $l30));
$l19 = $l42;
$l7 = $l42;
$l21 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l41 & ((int)((($l7 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))))) !== 1))) { goto B324; }
$t87 = F455::run($l0);
if (((((int)(($l21 <= ($t87 + (0.02))))) === 0))) { goto B324; }
$l39 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((($l7 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B246; }
if ((!(($l39 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B245; }
$l40 = (namespace\__loadI64($l0 + 1592));
$l43 = (namespace\__loadI32((($l25 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 84));
if ((!(($l43 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B244; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B243; }
$l8 = ($l25 + $l2) & 0xFFFFFFFF;
$l44 = (namespace\__loadI32((($l8 + 84) & 0xFFFFFFFF)));
if ((!(($l44 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B242; }
if (((($l7 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B350; }
$l45 = (namespace\__loadI32($l0 + 1584));
$t99 = namespace\__loadI328U((($l45 + ((($l43 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3107);
$t100 = namespace\__loadI328U((($l45 + ((($l44 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3106);
if (((((F821::run($t99, $t100)) & 1) === 0))) { goto B324; }
B350:
$t103 = F1186::run($l0, $l20);
$l39 = (\is_int($v64 = $l7 + $t103) ? $v64 : namespace\__add64($l7, $t103));
if (((($l39 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B239; }
$l43 = (int)((($l19 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)));
$l22 = (namespace\__loadF64((($l8 + 24) & 0xFFFFFFFF)));
if ((($l22 > (0.0)))) { goto B367; }
if ((((namespace\__loadI64((($l8 + 40) & 0xFFFFFFFF))) === 0))) { goto B366; }
B367:
$t109 = namespace\__loadF64($l0 + 4896);
$l21 = ($l21 + $l22) + $t109;
B366:
$l19 = ($l43) ? $l39 : $l19;
$l2 = ($l2 + 112) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B324:
$l22 = $l18;
if ((($l27 > (0.0)))) { goto B387; }
$l22 = $l18;
if (((($l42 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B387; }
$l22 = (F455::run($l0));
B387:
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B241; }
F703::run(($l5 + 5480) & 0xFFFFFFFF, 10, 0);
if ((($l24 !== 0))) { goto B399; }
namespace\__store24($l5 + 328, 0, $l31, $l25);
namespace\f528(($l5 + 328) & 0xFFFFFFFF, $l31, $l31, 2528185329);
$l24 = (namespace\__loadI64($l5 + 344));
$l31 = (namespace\__loadI64($l5 + 336));
$l25 = (namespace\__loadI32($l5 + 328));
B399:
$l2 = ($l25 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l5 + 328) & 0xFFFFFFFF, $l2, 112);
namespace\__copy($__bloodpdfEngineM, $l2, ($l5 + 5480) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, ($l5 + 168) & 0xFFFFFFFF, ($l5 + 328) & 0xFFFFFFFF, 112);
F1187::run($l0, ($l5 + 168) & 0xFFFFFFFF, $l13, $l15, $l14);
$t118 = namespace\__loadI64($l0 + 1592);
$l2 = (namespace\__loadI32($l5 + 252));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t118 ^ \PHP_INT_MIN)))) { goto B240; }
$l2 = ((namespace\__loadI32($l0 + 1584)) + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l45 = (namespace\__loadI328U($l2 + 3107));
$l44 = (namespace\__loadI328U($l2 + 3106));
$l2 = (F452::run($l44));
$l46 = (namespace\__loadF64($l5 + 192));
$l8 = (int)(($l46 <= (0.0)));
$l43 = (int)(((namespace\__loadI64($l5 + 208)) === 0));
$l21 = ($l41) ? ((($l7 === $l26)) ? ($l27 + $l21) : $l21) : $l21;
if (((((int)(($l21 > (0.0)))) === 0))) { goto B437; }
if ((($l21 <= ($l22 + (0.02))))) { goto B237; }
B437:
if (((((int)(($l23 > (0.0)))) === 0))) { goto B238; }
$l21 = $l23;
$t130 = F455::run($l0);
if (((((int)(($l23 <= ($t130 + (0.02))))) === 0))) { goto B238; }
goto B237;
B250:
namespace\f48(1264092664, 187);
namespace\__trap();
B249:
namespace\f48(1264092664, 243);
namespace\__trap();
B248:
namespace\f48(1264092664, 233);
namespace\__trap();
B247:
namespace\f45(1264092664, 252);
namespace\__trap();
B246:
namespace\f45(1264092664, 287);
namespace\__trap();
B245:
namespace\f48(1264092664, 284);
namespace\__trap();
B244:
namespace\f48(1264092664, 277);
namespace\__trap();
B243:
namespace\f48(1264092664, 298);
namespace\__trap();
B242:
namespace\f48(1264092664, 291);
namespace\__trap();
B241:
namespace\f48(1264092664, 392);
namespace\__trap();
B240:
namespace\f48(1264092664, 412);
namespace\__trap();
B239:
namespace\f45(1264092664, 316);
namespace\__trap();
B238:
$t132 = namespace\__loadF64($l0 + 4896);
$l21 = $l46 + $t132;
B237:
$l8 = $l8 & $l43;
$l22 = 0.0;
if ((((namespace\__loadI328U($l0 + 3492)) !== 1))) { goto B493; }
if ((((namespace\__loadF64($l0 + 4920)) != (0.0)))) { goto B493; }
$l22 = 0.0;
if (((((int)(((namespace\f440($l0)) > (0.0)))) === 0))) { goto B493; }
$l22 = (namespace\__loadF64($l0 + 4896));
B493:
if (($l8)) { goto B515; }
$t141 = namespace\__loadF64($l0 + 4920);
$t142 = namespace\f440($l0);
if (((((int)(((($l21 - $l22) + $t141) <= ($t142 + (0.02))))) === 0))) { goto B514; }
B515:
if (((($l2 & 1) === 0))) { goto B512; }
goto B513;
B514:
if (($l2 & 1)) { goto B513; }
if (((((F1188::run($l0, ($l5 + 168) & 0xFFFFFFFF)) & 1) === 0))) { goto B513; }
$l8 = 0;
goto B512;
B513:
if ((((namespace\__loadI64($l0 + 4968)) !== 0))) { goto B535; }
if (((namespace\__loadI328U($l0 + 3494)))) { goto B512; }
if (((namespace\__loadI328U($l0 + 5038)) & 1)) { goto B512; }
B535:
$t154 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
$l2 = (F1189::run($l0, ($l5 + 168) & 0xFFFFFFFF, ($l2 & 1) ? $l44 : 0, $l36, ($l29 & 1) ? 0 : $l16, $l3, (($l7 === 0)) ? 1299584 : $t154, $l7));
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B551; }
$t159 = namespace\__loadI32($l5 + 200);
$t160 = namespace\__loadI64($l5 + 208);
$t161 = namespace\__loadI64($l5 + 216);
namespace\f442($t159, $t160, $t161);
goto B85;
B551:
if (((($l2 & 1) === 0))) { goto B512; }
if ((($l30 !== 0))) { goto B563; }
$l7 = (namespace\__loadI64($l0 + 3088));
if ((($l7 === 0))) { goto B563; }
$l2 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B572; }
namespace\__store24($l5 + 328, 0, $l7, $l2);
F767::run(($l5 + 328) & 0xFFFFFFFF, $l7, $l7, 2528185329);
$l2 = (namespace\__loadI32($l5 + 328));
$l7 = (namespace\__loadI64($l5 + 336));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l5 + 344)), $l7, $l2);
B572:
F1190::run($l2, ($l5 + 280) & 0xFFFFFFFF);
B563:
if ((((1 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B509; }
$l7 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((($l7 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B509; }
$l19 = (namespace\__loadI64($l0 + 3088));
if ((($l19 === 0))) { goto B508; }
$l7 = (namespace\__loadI64($l0 + 4976));
$l2 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B606; }
namespace\__store24($l5 + 5480, 0, $l19, $l2);
F767::run(($l5 + 5480) & 0xFFFFFFFF, $l19, $l19, 3258723903);
$l2 = (namespace\__loadI32($l5 + 5480));
$l19 = (namespace\__loadI64($l5 + 5488));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l5 + 5496)), $l19, $l2);
B606:
F768::run(($l5 + 5480) & 0xFFFFFFFF, $l2, $l12, $l11, $l10, $l9, $l4, 1);
namespace\__zero24($l5 + 5344);
F1178::run(($l5 + 5368) & 0xFFFFFFFF, ($l5 + 5480) & 0xFFFFFFFF, $l2, $l7, $l16, $l3, ($l5 + 5344) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 5360)) === 0))) { goto B630; }
namespace\f80((namespace\__loadI6432U($l5 + 5344)));
B630:
if (((($l16 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B637; }
$l19 = (namespace\__loadI64($l2 + 2584));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B511; }
$l43 = (namespace\__loadI32($l2 + 2576));
$l44 = namespace\__mul32((($l7 & 0xFFFFFFFF)), 648);
if (((namespace\__loadI328U((($l43 + $l44) & 0xFFFFFFFF) + 638)))) { goto B637; }
if ((((namespace\__loadI64($l2 + 2592)) !== 0))) { goto B650; }
namespace\__store24($l5 + 328, 0, $l19, $l43);
F995::run(($l5 + 328) & 0xFFFFFFFF, $l19, $l19, 1187237217);
$l43 = (namespace\__loadI32($l5 + 328));
$l7 = (namespace\__loadI64($l5 + 336));
namespace\__store24($l2 + 2576, (namespace\__loadI64($l5 + 344)), $l7, $l43);
B650:
$l7 = (\is_int($v64 = $l16 + -2) ? $v64 : namespace\__add64($l16, -2));
$l43 = ($l43 + $l44) & 0xFFFFFFFF;
$l19 = (namespace\__loadI64($l43 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B510; }
$l41 = (namespace\__loadI32($l43 + 80));
if ((((namespace\__loadI64($l43 + 96)) !== 0))) { goto B677; }
namespace\__store24($l5 + 328, 0, $l19, $l41);
F1179::run(($l5 + 328) & 0xFFFFFFFF, $l19, $l19, 1187237217);
$l41 = (namespace\__loadI32($l5 + 328));
$l19 = (namespace\__loadI64($l5 + 336));
namespace\__store24($l43 + 80, (namespace\__loadI64($l5 + 344)), $l19, $l41);
B677:
$l43 = ($l41 + (((($l7 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l43 + 16)) === 0))) { goto B696; }
namespace\f80((namespace\__loadI6432U($l43)));
B696:
namespace\__zero24($l43);
namespace\__storeI64((((namespace\__loadI32($l2 + 2576)) + $l44) & 0xFFFFFFFF) + 536, (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1)));
B637:
namespace\__copy($__bloodpdfEngineM, ($l5 + 328) & 0xFFFFFFFF, ($l5 + 5480) & 0xFFFFFFFF, 5016);
F772::run(($l5 + 328) & 0xFFFFFFFF, $l2, $l12, $l11, $l10, $l9, $l4, $l3);
namespace\__copy($__bloodpdfEngineM, ($l5 + 56) & 0xFFFFFFFF, ($l5 + 5368) & 0xFFFFFFFF, 112);
$t209 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
$t211 = F1184::run($l0, $l3, (($l7 === 0)) ? 1299584 : $t209, $l7);
$t212 = namespace\__loadI32($l5 + 200);
$t213 = namespace\__loadI64($l5 + 208);
$t214 = namespace\__loadI64($l5 + 216);
namespace\f442($t212, $t213, $t214);
namespace\__copy($__bloodpdfEngineM, ($l5 + 168) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, 112);
F1187::run($l0, ($l5 + 168) & 0xFFFFFFFF, $l13, $l15, $l14);
B512:
if ((($l30 !== 0))) { goto B724; }
$t216 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
$l29 = (F1184::run($l0, $l3, (($l7 === 0)) ? 1299584 : $t216, $l7));
B724:
$l22 = (namespace\__loadF64($l5 + 192));
$l21 = (namespace\__loadF64($l0 + 4920));
$t221 = namespace\__loadF64($l0 + 4896);
$t222 = namespace\f440($l0);
if (((((int)((($l22 + ((($l21 > (0.0))) ? ($l21 + $t221) : (0.0))) > ($t222 + (0.02))))) === 0))) { goto B217; }
if (((((F846::run(($l5 + 168) & 0xFFFFFFFF)) & 1) === 0))) { goto B217; }
F1191::run($l0, ($l5 + 168) & 0xFFFFFFFF, $l3);
$t226 = namespace\__loadF64($l0 + 5000);
$t227 = namespace\__loadF64($l0 + 4896);
namespace\__storeF64($l0 + 5000, ($t226 + $l22) + $t227);
$l21 = (namespace\__loadF64($l0 + 4872));
if ((($l21 == (0.0)))) { goto B748; }
F612::run(($l5 + 168) & 0xFFFFFFFF, $l21, 0.0, $l10, $l9);
B748:
$t230 = namespace\__loadI64($l0 + 2872);
$l2 = (namespace\__loadI32($l0 + 3448));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t230 ^ \PHP_INT_MIN)))) { goto B507; }
$l21 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824));
namespace\__copy($__bloodpdfEngineM, ($l5 + 5480) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, 112);
$t235 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
F1192::run($l0, ($l5 + 5480) & 0xFFFFFFFF, $l3, (($l7 === 0)) ? 1299584 : $t235, $l7);
$l2 = 0;
if ((((namespace\__loadI64($l0 + 3088)) === 0))) { goto B216; }
$t239 = namespace\__loadI32($l0 + 3080);
$t240 = namespace\__loadI64($l0 + 4976);
if (((((F1193::run($t239, $t240, (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) ^ 4294967295) | $l29) & 1)) { goto B216; }
$t243 = namespace\__loadI64($l0 + 2872);
$l43 = (namespace\__loadI32($l0 + 3448));
if ((!(($l43 ^ \PHP_INT_MIN) < ($t243 ^ \PHP_INT_MIN)))) { goto B218; }
if ((((namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l43 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824)) == $l21))) { goto B216; }
$l2 = 1;
goto B216;
B511:
namespace\f48(593618608, 24);
namespace\__trap();
B510:
namespace\f48(593618608, 30);
namespace\__trap();
B509:
$t249 = namespace\__loadI32($l5 + 200);
$t250 = namespace\__loadI64($l5 + 208);
$t251 = namespace\__loadI64($l5 + 216);
namespace\f442($t249, $t250, $t251);
goto B84;
B508:
$t252 = namespace\__loadI32($l5 + 200);
$t253 = namespace\__loadI64($l5 + 208);
$t254 = namespace\__loadI64($l5 + 216);
namespace\f442($t252, $t253, $t254);
$l34 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l30 = $l7;
continue 1;
B507:
break;
}
namespace\f48(1264092664, 684);
namespace\__trap();
B218:
namespace\f48(1264092664, 727);
namespace\__trap();
B217:
if (($l8)) { goto B822; }
$t256 = namespace\__loadI328U($l0 + 5037);
$t257 = namespace\__loadI64($l0 + 4968);
$t258 = namespace\__loadI328U($l0 + 5036);
$t259 = namespace\__loadF64($l0 + 4904);
F806::run($l0, ($l5 + 168) & 0xFFFFFFFF, $t256, $t257, $t258, $t259);
$l21 = (namespace\f440($l0));
if ((((namespace\__loadI328U($l0 + 3492)) === 0))) { goto B819; }
$t263 = namespace\__loadF64($l0 + 4920);
$l21 = $l21 - $t263;
$l7 = (namespace\__loadI64($l5 + 208));
if (((((int)(($l7 === 0))) === 0))) { goto B821; }
$l2 = 1299584;
goto B820;
B822:
$t266 = namespace\__loadI32($l5 + 200);
$t267 = namespace\__loadI64($l5 + 208);
$t268 = namespace\__loadI64($l5 + 216);
namespace\f442($t266, $t267, $t268);
namespace\__storeI328($l0 + 5033, $l45);
$l2 = 0;
goto B215;
B821:
$l2 = (namespace\__loadI32($l5 + 200));
if ((((namespace\__loadI64($l5 + 216)) !== 0))) { goto B820; }
namespace\__store24($l5 + 328, 0, $l7, $l2);
namespace\f528(($l5 + 328) & 0xFFFFFFFF, $l7, $l7, 2528185329);
namespace\__storeI32($l5 + 204, 0);
namespace\__storeI64($l5 + 216, (namespace\__loadI64($l5 + 344)));
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l5 + 336)));
$l2 = (namespace\__loadI32($l5 + 328));
namespace\__storeI32($l5 + 200, $l2);
B820:
$l21 = $l21 + (0.02);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B819; }
if (((((int)(((namespace\__loadF64((($l2 + 24) & 0xFFFFFFFF))) > $l21))) === 0))) { goto B876; }
namespace\__storeI64($l5 + 48, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l5 + 40, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l2)));
F802::run($l0, $l2, $l3);
namespace\__storeI64($l2, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l5 + 48)));
B876:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
B819:
F1191::run($l0, ($l5 + 168) & 0xFFFFFFFF, $l3);
$l41 = (namespace\__loadI32($l0 + 3448));
$t287 = F611::run($l0);
$t288 = namespace\__loadF64($l0 + 4864);
$t289 = namespace\__loadF64($l0 + 4872);
$l21 = ($t287 + $t288) + $t289;
$t290 = F443::run($l0);
$t291 = namespace\__loadF64($l0 + 3368);
$l23 = (namespace\__loadF64($l5 + 176));
$l22 = ($t290 + $t291) - $l23;
if ((((namespace\__loadI32($l5 + 260)) !== 4294967295))) { goto B917; }
if (((namespace\__loadI3216U($l5 + 272)) & 65535)) { goto B917; }
$l43 = (namespace\__loadI32($l5 + 200));
$l2 = ($l43 + 92) & 0xFFFFFFFF;
$l7 = -1;
$l39 = (namespace\__loadI64($l5 + 208));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l39 === $l7))) { goto B916; }
if ((((namespace\__loadI32($l2)) !== 4294967295))) { goto B917; }
$l44 = ($l2 + 4294967244) & 0xFFFFFFFF;
$l2 = ($l2 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l44)) === 0))) { continue 1; }
break;
}
B917:
F612::run(($l5 + 168) & 0xFFFFFFFF, $l21, $l22, $l10, $l9);
F613::run($l0, ($l5 + 168) & 0xFFFFFFFF, $l41);
goto B915;
B916:
namespace\__storeF64($l5 + 176, $l22 + $l23);
$t304 = namespace\__loadF64($l5 + 168);
namespace\__storeF64($l5 + 168, $l21 + $t304);
$l20 = 0;
$l37 = (namespace\__loadI32($l5 + 204));
$l38 = (namespace\__loadI64($l5 + 216));
$l40 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l39))) { goto B959; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B207; }
$l44 = namespace\__mul32((($l20 & 0xFFFFFFFF)), 112);
$l2 = ($l43 + $l44) & 0xFFFFFFFF;
$t309 = namespace\__loadF64($l2 + 8);
$l23 = $l22 + $t309;
$t310 = namespace\__loadF64($l2);
$l46 = $l21 + $t310;
$l47 = (namespace\__loadF64($l2 + 24));
$l48 = (namespace\__loadF64($l2 + 16));
if ((($l38 !== 0))) { goto B976; }
namespace\__storeI64($l5 + 344, 0);
namespace\__storeI64($l5 + 336, $l40);
$l37 = 0;
namespace\__storeI32($l5 + 332, 0);
namespace\__storeI32($l5 + 328, $l43);
namespace\f528(($l5 + 328) & 0xFFFFFFFF, $l40, $l40, 2528185329);
$l38 = (namespace\__loadI64($l5 + 344));
$l40 = (namespace\__loadI64($l5 + 336));
$l43 = (namespace\__loadI32($l5 + 328));
B976:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l2 = ($l43 + $l44) & 0xFFFFFFFF;
namespace\__storeF64($l2 + 24, $l47);
namespace\__storeF64($l2 + 16, $l48);
namespace\__storeF64($l2 + 8, $l23);
namespace\__storeF64($l2, $l46);
$l7 = (namespace\__loadI6416U($l2 + 104));
$l19 = (namespace\__loadI6432U($l2 + 100));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
F694::run($l10, $l19, $l21, $l22);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
}
break;
}
B959:
namespace\__storeI64($l5 + 216, $l38);
namespace\__storeI64($l5 + 208, $l40);
namespace\__storeI32($l5 + 200, $l43);
namespace\__storeI32($l5 + 204, $l37);
if ((((namespace\__loadI64($l0 + 2696)) === 0))) { goto B915; }
F773::run($l0, ($l5 + 168) & 0xFFFFFFFF, $l41, 0);
B915:
$l7 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B206; }
$l21 = (namespace\__loadF64($l5 + 192));
namespace\__copy($__bloodpdfEngineM, ($l5 + 5480) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, 112);
$l2 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B1032; }
namespace\__store24($l5 + 328, 0, $l7, $l2);
F619::run(($l5 + 328) & 0xFFFFFFFF, $l7, $l7, 2528185329);
$l2 = (namespace\__loadI32($l5 + 328));
$l7 = (namespace\__loadI64($l5 + 336));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l5 + 344)), $l7, $l2);
B1032:
namespace\f439(((($l2 + ((($l41 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l5 + 5480) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3494, 0);
$t331 = namespace\__loadF64($l0 + 3368);
$l22 = (namespace\__loadF64($l0 + 4896));
namespace\__storeF64($l0 + 3368, ($l21 + $t331) + $l22);
$t333 = namespace\__loadF64($l0 + 5000);
namespace\__storeF64($l0 + 5000, $l22 + ($l21 + $t333));
$t334 = namespace\__loadI64($l0 + 4968);
$l7 = (\is_int($v64 = $t334 + 1) ? $v64 : namespace\__add64($t334, 1));
if ((($l7 === 0))) { goto B205; }
namespace\__storeI64($l0 + 4968, $l7);
$l2 = 0;
B216:
namespace\__storeI328($l0 + 5033, $l45);
if (($l8)) { goto B215; }
namespace\__storeI328($l0 + 5032, 0);
B215:
if (((namespace\__loadI328U($l0 + 3495)))) { goto B1071; }
if (((((F452::run($l45)) & 1) === 0))) { goto B1071; }
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$t341 = namespace\__loadI328U($l0 + 5034);
$t342 = namespace\__loadI64($l0 + 4968);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$t343 = namespace\__loadI32($l4);
$l7 = (namespace\__loadI64($l4 + 8));
$t345 = F1194::run($l0, $l45, $t341 & ((int)(($t342 !== 0))), 1, $l16, $l3, (($l7 === 0)) ? 1299584 : $t343, $l7);
if ((((($l2 | $t345) & 1) === 0))) { continue 1; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { continue 1; }
goto B84;
B1071:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((($l2 & ((int)((($l30 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))))) !== 1))) { continue 1; }
break;
}
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
goto B84;
B207:
namespace\f48(1264092664, 894);
namespace\__trap();
B206:
namespace\f48(1264092664, 979);
namespace\__trap();
B205:
namespace\f45(1264092664, 1017);
namespace\__trap();
B91:
$t349 = namespace\__loadI32($l1);
$t350 = namespace\__loadI64($l1 + 8);
$t351 = namespace\__loadI64($l1 + 16);
namespace\f150($t349, $t350, $t351);
goto B86;
B87:
$t352 = namespace\__loadI32($l1);
$t353 = namespace\__loadI64($l1 + 8);
$t354 = namespace\__loadI64($l1 + 16);
namespace\f150($t352, $t353, $t354);
B86:
$__bloodpdfEngineG0 = ($l5 + 10496) & 0xFFFFFFFF;
return;
B85:
$l16 = $l28;
B84:
namespace\f150($l25, $l31, $l24);
continue 1;
}
}
}
