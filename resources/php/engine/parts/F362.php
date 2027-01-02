<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F362 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0;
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
$l54 = 0.0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l20 = ($__bloodpdfEngineG0 - 13360) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l20;
namespace\__fill($__bloodpdfEngineM, ($l20 + 2688) & 0xFFFFFFFF, 0, 1920);
namespace\__zero24($l20 + 464);
namespace\__storeI64($l20 + 456, 0);
$t0 = namespace\__loadI32($l7);
$l21 = (namespace\__loadI64($l7 + 8));
$l22 = (($l21 === 0)) ? 1299584 : $t0;
$l23 = ($l0 + 328) & 0xFFFFFFFF;
$l24 = ($l0 + 152) & 0xFFFFFFFF;
$l25 = ($l0 + 304) & 0xFFFFFFFF;
$l26 = ($l0 + 280) & 0xFFFFFFFF;
$l27 = (namespace\__loadI32($l17));
$l28 = (namespace\__loadI64($l17 + 8));
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 !== $l29))) { goto B66; }
$l29 = $l28;
goto B63;
B66:
namespace\__copy($__bloodpdfEngineM, ($l20 + 192) & 0xFFFFFFFF, $l27, 112);
F424::run(($l20 + 192) & 0xFFFFFFFF);
namespace\f70(($l20 + 64) & 0xFFFFFFFF, 0, 0, 0, 112, 3306154057);
$l30 = (namespace\__loadI64($l20 + 72));
$l31 = (namespace\__loadI32($l20 + 64));
namespace\__copy($__bloodpdfEngineM, $l31, ($l20 + 192) & 0xFFFFFFFF, 112);
$l32 = (F425::run($l31, 1, $l4, $l22, $l21, 0));
namespace\f150($l31, 1, $l30);
$l27 = ($l27 + 144) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if (((($l32 & 1) === 0))) { continue 1; }
break;
}
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
B63:
namespace\__copy($__bloodpdfEngineM, ($l20 + 80) & 0xFFFFFFFF, $l1, 112);
$l31 = 1;
if (((F426::run(($l9 + 192) & 0xFFFFFFFF)) & 1)) { goto B93; }
$t11 = F426::run(($l9 + 216) & 0xFFFFFFFF);
$l31 = ((int)((($l29 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) | $t11;
B93:
$t12 = namespace\__loadI32($l14 + 3024);
$t13 = namespace\__loadI64($l14 + 3032);
$l29 = (F427::run($t12, $t13));
$l27 = 0;
namespace\__fill($__bloodpdfEngineM, ($l20 + 9856) & 0xFFFFFFFF, 0, 3504);
$t15 = namespace\__loadI64($l4 + 264);
$l32 = (namespace\__loadI32($l20 + 164));
if ((!(($l32 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B106; }
$l27 = (namespace\__loadI328U((((namespace\__loadI32($l4 + 256)) + ((($l32 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
B106:
$t20 = namespace\__loadI32($l20 + 172);
F428::run(($l20 + 4656) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l27, $t20);
namespace\__copy($__bloodpdfEngineM, ($l20 + 9856) & 0xFFFFFFFF, ($l20 + 4656) & 0xFFFFFFFF, 3504);
namespace\__storeI64($l20 + 13296, $l29);
$l6 = ((($l20 + 9856) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l20 + 10520)) !== 1))) { goto B121; }
F429::run($l6);
B121:
namespace\__copy($__bloodpdfEngineM, $l6, $l15, 664);
$t23 = namespace\__loadI32($l20 + 13152);
$t24 = namespace\__loadI64($l20 + 13160);
$t25 = namespace\__loadI64($l20 + 13168);
F430::run($t23, $t24, $t25);
namespace\__storeI64($l20 + 13168, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l20 + 13160, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l20 + 13152, (namespace\__loadI64($l17)));
$l15 = ($l20 + 12416) & 0xFFFFFFFF;
F381::run($l15);
namespace\__copy($__bloodpdfEngineM, $l15, $l19, 152);
F431::run(($l20 + 9856) & 0xFFFFFFFF, $l1, $l11, 0);
$l32 = ($l20 + 13152) & 0xFFFFFFFF;
$l29 = $l3;
$l27 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B145; }
F431::run(($l20 + 9856) & 0xFFFFFFFF, $l27, $l11, 1);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B145:
$l30 = (namespace\__loadI64($l16 + 8));
if ((($l30 === 0))) { goto B157; }
namespace\f73(($l20 + 40) & 0xFFFFFFFF, 0, 0, 0, 240, $l30, 0, 2089719357);
namespace\__storeI64($l20 + 9840, 0);
namespace\__storeI32($l20 + 9836, 0);
namespace\__storeI64($l20 + 9848, (namespace\__loadI64($l20 + 56)));
namespace\__storeI6432($l20 + 9832, (namespace\__loadI64($l20 + 40)));
$l28 = (namespace\__loadI64($l16 + 16));
$l29 = $l30;
$l4 = (namespace\__loadI32($l16));
$l27 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B175; }
namespace\__copy($__bloodpdfEngineM, ($l20 + 9600) & 0xFFFFFFFF, $l27, 232);
if ((($l28 !== 0))) { goto B181; }
F432::run(($l20 + 9600) & 0xFFFFFFFF);
B181:
$l17 = (namespace\f249(($l20 + 9832) & 0xFFFFFFFF, 240, 2089719357));
namespace\__storeI328($l17, 1);
namespace\__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l20 + 9600) & 0xFFFFFFFF, 232);
$t39 = namespace\__loadI64($l20 + 9840);
namespace\__storeI64($l20 + 9840, (\is_int($v64 = $t39 + 1) ? $v64 : namespace\__add64($t39, 1)));
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l27 = ($l27 + 232) & 0xFFFFFFFF;
continue 1;
}
B175:
$l29 = (namespace\__loadI64(0 + 1299352));
$l21 = $l29 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l21 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1)))) | ($l29 & -4294967296));
F433::run($l4, ($l4) ? ((($l28 === 0)) ? $l30 : 0) : $l30, $l28);
namespace\__storeI6432(0 + 1299352, $l29);
$t41 = namespace\__loadI32($l20 + 13104);
$t42 = namespace\__loadI64($l20 + 13112);
$t43 = namespace\__loadI64($l20 + 13120);
F434::run($t41, $t42, $t43);
namespace\__storeI64($l20 + 13120, (namespace\__loadI64($l20 + 9848)));
namespace\__storeI64($l20 + 13112, (namespace\__loadI64($l20 + 9840)));
namespace\__storeI64($l20 + 13104, (namespace\__loadI64($l20 + 9832)));
goto B156;
B157:
$t47 = namespace\__loadI32($l16);
$t48 = namespace\__loadI64($l16 + 8);
$t49 = namespace\__loadI64($l16 + 16);
F433::run($t47, $t48, $t49);
B156:
F435::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF);
namespace\__storeI328($l20 + 13356, 1);
namespace\__storeI328($l20 + 13357, (namespace\__loadI328U($l9 + 301)));
$l27 = 1;
if (($l31 & 1)) { goto B225; }
$t52 = namespace\__loadI32($l20 + 12696);
$l29 = (namespace\__loadI64($l20 + 12704));
$l27 = (F425::run($l2, $l3, ($l20 + 11184) & 0xFFFFFFFF, (($l29 === 0)) ? 1299584 : $t52, $l29, 0));
B225:
namespace\__storeI328($l20 + 13358, $l27 & 1);
$t55 = namespace\__loadI64($l20 + 120);
$l29 = (\is_int($v64 = $t55 + 1) ? $v64 : namespace\__add64($t55, 1));
$l27 = ((namespace\__loadI32($l20 + 112)) + 84) & 0xFFFFFFFF;
$l16 = ($l20 + 112) & 0xFFFFFFFF;
$l31 = (namespace\__loadI32($l20 + 11448));
$l4 = (namespace\__loadI32($l20 + 11440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
if ((($l29 === 0))) { goto B247; }
$l17 = (namespace\__loadI32($l27));
if ((($l17 >= $l31))) { goto B246; }
$l27 = ($l27 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l4 + ((($l17 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) !== 2))) { continue 1; }
break;
}
namespace\__storeI32($l20 + 13328, 1);
B247:
$t64 = namespace\__loadI64($l20 + 12184);
$l27 = (namespace\__loadI32($l20 + 168));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B265; }
$l5 = ($l20 + 12048) & 0xFFFFFFFF;
$l27 = ((namespace\__loadI32($l20 + 12176)) + ((($l27 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l33 = (namespace\__loadF64($l27 + 24));
$l34 = (namespace\__loadF64($l27 + 64));
$l35 = (namespace\__loadF64($l27 + 32));
$l36 = (F436::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF));
$l37 = ($l20 + 11184) & 0xFFFFFFFF;
F437::run(($l20 + 80) & 0xFFFFFFFF, $l37, 0);
$t72 = namespace\__loadI32($l20 + 11440);
$t73 = namespace\__loadI64($l20 + 11448);
$t74 = namespace\__loadI32($l20 + 12176);
$t75 = namespace\__loadI64($l20 + 12184);
$t76 = namespace\__loadI32($l20 + 12696);
$l29 = (namespace\__loadI64($l20 + 12704));
if (((F438::run(($l20 + 80) & 0xFFFFFFFF, $t72, $t73, $t74, $t75, (($l29 === 0)) ? 1299584 : $t76, $l29)) & 1)) { goto B286; }
if (((namespace\__loadI3216U($l20 + 184)) & 65535)) { goto B286; }
$t82 = namespace\__loadI64($l20 + 11448);
$l27 = (namespace\__loadI32($l20 + 164));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B284; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l20 + 11440)) + ((($l27 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109)) !== 1))) { goto B285; }
B286:
namespace\__zero24($l20 + 9576);
namespace\__storeI64($l20 + 9552, 0);
namespace\__storeI64($l20 + 9560, 0);
namespace\__storeI64($l20 + 9568, 0);
$l28 = (namespace\__loadI64($l20 + 128));
$l30 = (namespace\__loadI64($l20 + 120));
$l29 = $l30;
$l17 = (namespace\__loadI32($l20 + 112));
$l27 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B324; }
namespace\__copy($__bloodpdfEngineM, ($l20 + 9296) & 0xFFFFFFFF, $l27, 112);
if ((($l28 !== 0))) { goto B330; }
F424::run(($l20 + 9296) & 0xFFFFFFFF);
B330:
namespace\f439(((namespace\__loadI328U($l20 + 9403)) & 16) ? (($l20 + 9576) & 0xFFFFFFFF) : (($l20 + 9552) & 0xFFFFFFFF), ($l20 + 9296) & 0xFFFFFFFF);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B324:
$l21 = (namespace\__loadI64(0 + 1299352));
$l29 = $l21 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l21 & -4294967296));
$l29 = 0;
namespace\f150($l17, ($l17) ? ((($l28 === 0)) ? $l30 : 0) : $l30, $l28);
namespace\__storeI6432(0 + 1299352, $l21);
namespace\__storeI64($l16, (namespace\__loadI64($l20 + 9552)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l20 + 9560)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l20 + 9568)));
namespace\f150(0, 0, 0);
if ((($l36 == (0.0)))) { goto B356; }
$t99 = namespace\f440(($l20 + 9856) & 0xFFFFFFFF);
if (((((int)(($l36 <= $t99))) === 0))) { goto B356; }
$t101 = namespace\__loadF64($l20 + 13224);
namespace\__storeF64($l20 + 13224, $l36 + $t101);
B356:
namespace\__copy($__bloodpdfEngineM, ($l20 + 4656) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l20 + 80) & 0xFFFFFFFF, 0, 112);
F441::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 4656) & 0xFFFFFFFF, $l33, $l2, $l3, $l11, $l12, $l13);
$l38 = (namespace\__loadI64($l20 + 9592));
$l30 = (namespace\__loadI64($l20 + 9584));
$l17 = (namespace\__loadI32($l20 + 9576));
$l27 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 !== $l29))) { goto B380; }
$l29 = $l30;
goto B379;
B380:
namespace\__copy($__bloodpdfEngineM, ($l20 + 9440) & 0xFFFFFFFF, $l27, 112);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((((namespace\__loadI328U($l20 + 13351)) !== 1))) { goto B378; }
$t108 = namespace\__loadI32($l20 + 9472);
$t109 = namespace\__loadI64($l20 + 9480);
$t110 = namespace\__loadI64($l20 + 9488);
namespace\f442($t108, $t109, $t110);
B379:
$l28 = (namespace\__loadI64(0 + 1299352));
$l21 = $l28 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l21 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1)))) | ($l28 & -4294967296));
if ((($l17 === 0))) { goto B375; }
if ((($l38 === 0))) { goto B375; }
$l28 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
$l27 = (int)((($l30 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)));
$l30 = 0;
$l28 = ($l27) ? 0 : $l28;
$l27 = ((((namespace\__mul32((($l29 & 0xFFFFFFFF)), 112)) + $l17) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B375; }
$t115 = namespace\__loadI32($l27);
$t116 = namespace\__loadI64($l27 + 8);
$t117 = namespace\__loadI64($l27 + 16);
namespace\f442($t115, $t116, $t117);
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B378:
F441::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 9440) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B375:
namespace\f150($l17, $l30, $l38);
namespace\__storeI6432(0 + 1299352, $l21);
goto B244;
B285:
$l39 = ((int)(($l35 == (0.0)))) & ((int)(($l34 == (0.0))));
$t118 = F443::run(($l20 + 9856) & 0xFFFFFFFF);
F444::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF, 0, $l36 + $t118);
$t119 = F443::run(($l20 + 9856) & 0xFFFFFFFF);
F445::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF, 0, $l33, $l36 + $t119);
$t120 = namespace\__loadI32($l20 + 12696);
$l29 = (namespace\__loadI64($l20 + 12704));
F446::run(($l20 + 4656) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF, $l5, (($l29 === 0)) ? 1299584 : $t120, $l29);
$l40 = (namespace\__loadF64($l20 + 4664));
$l21 = (namespace\__loadI64($l20 + 128));
$l19 = (namespace\__loadI32($l20 + 112));
$l30 = (namespace\__loadI64($l20 + 120));
namespace\f150(0, 0, 0);
namespace\__zero24($l16);
F447::run(($l20 + 9296) & 0xFFFFFFFF, (($l30 === 0)) ? 1299584 : $l19, $l30, ($l20 + 9856) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l20 + 9440) & 0xFFFFFFFF, 0, 48);
$l41 = (namespace\__loadI32($l20 + 9416));
$l42 = (namespace\__loadI64($l20 + 9424));
$l43 = (($l42 === 0)) ? 1299584 : $l41;
$t128 = namespace\__loadI32($l20 + 9392);
$l44 = (namespace\__loadI64($l20 + 9400));
$l45 = (($l44 === 0)) ? 1299584 : $t128;
$l1 = (namespace\__loadI32($l20 + 9368));
$l46 = (namespace\__loadI64($l20 + 9376));
$l47 = (($l46 === 0)) ? 1299584 : $l1;
$t132 = namespace\__loadI32($l20 + 9344);
$l48 = (namespace\__loadI64($l20 + 9352));
$l49 = (($l48 === 0)) ? 1299584 : $t132;
$t134 = namespace\__loadI32($l20 + 9320);
$l50 = (namespace\__loadI64($l20 + 9328));
$l51 = (($l50 === 0)) ? 1299584 : $t134;
$t136 = namespace\__loadI32($l20 + 9296);
$l52 = (namespace\__loadI64($l20 + 9304));
$l53 = (($l52 === 0)) ? 1299584 : $t136;
$l54 = $l34 + ($l35 + $l36);
$l28 = 0;
$l55 = 0;
goto B245;
B284:
namespace\f48(1044859678, 191);
namespace\__trap();
B265:
namespace\f48(1044859678, 142);
namespace\__trap();
B246:
namespace\f48(1044859678, 121);
namespace\__trap();
B245:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = ((($l46 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l46;
$l7 = $l55 ^ 1;
$l17 = ($l28 & 0xFFFFFFFF);
$l27 = ($l19 + ((($l17 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l29 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 !== $l29))) { goto B512; }
$l28 = $l30;
goto B511;
B512:
namespace\__copy($__bloodpdfEngineM, ($l20 + 9184) & 0xFFFFFFFF, $l27, 112);
if ((($l21 !== 0))) { goto B519; }
F424::run(($l20 + 9184) & 0xFFFFFFFF);
B519:
$l28 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((((namespace\__loadI328U($l20 + 13351)) !== 1))) { goto B510; }
$t142 = namespace\__loadI32($l20 + 9216);
$t143 = namespace\__loadI64($l20 + 9224);
$t144 = namespace\__loadI64($l20 + 9232);
namespace\f442($t142, $t143, $t144);
B511:
F448::run(($l20 + 9296) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64(0 + 1299352));
$l38 = $l29 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l38 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1)))) | ($l29 & -4294967296));
if ((($l19 === 0))) { goto B506; }
if ((($l21 === 0))) { goto B506; }
$l29 = (\is_int($v64 = $l30 - $l28) ? $v64 : namespace\__sub64($l30, $l28));
$l27 = (int)((($l30 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)));
$l30 = 0;
$l29 = ($l27) ? 0 : $l29;
$l27 = ((((namespace\__mul32((($l28 & 0xFFFFFFFF)), 112)) + $l19) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B506; }
$t149 = namespace\__loadI32($l27);
$t150 = namespace\__loadI64($l27 + 8);
$t151 = namespace\__loadI64($l27 + 16);
namespace\f442($t149, $t150, $t151);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l27 = ($l27 + 112) & 0xFFFFFFFF;
continue 1;
}
B510:
$t152 = namespace\__loadI64($l20 + 11448);
$l31 = (namespace\__loadI32($l20 + 9268));
if ((!(($l31 ^ \PHP_INT_MIN) < ($t152 ^ \PHP_INT_MIN)))) { goto B505; }
if ((($l38 === $l29))) { goto B504; }
$l4 = (namespace\__loadI328U((($l1 + $l17) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI328U($l20 + 9291));
$l31 = ((namespace\__loadI32($l20 + 11440)) + ((($l31 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l31 + 3060)) & 6) === 2))) { goto B501; }
$l16 = (namespace\__loadI328U($l31 + 3112));
$l34 = (namespace\__loadF64($l20 + 9192));
$l31 = (namespace\__loadI328U($l31 + 3111));
if (((($l31 & 255) === 0))) { goto B507; }
$l35 = (namespace\__loadF64($l20 + 9208));
$t166 = namespace\__loadI32($l20 + 13304);
if (((($l7 & ((int)(($t166 === 0)))) !== 1))) { goto B587; }
if (((namespace\__loadI328U($l20 + 13350)) & 1)) { goto B586; }
B587:
F449::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 9184) & 0xFFFFFFFF, $l33, $l31, $l16, $l34, $l35, $l4, $l40, 0, ($l20 + 9440) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l27 = ($l27 + 112) & 0xFFFFFFFF;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l29 = $l28;
continue 1;
B586:
break;
}
$l56 = $l34 - $l40;
if ((($l39 === 0))) { goto B605; }
$l56 = (F450::run($l36, $l56));
goto B604;
B605:
$l56 = $l54 + $l56;
B604:
$t172 = namespace\f440(($l20 + 9856) & 0xFFFFFFFF);
if (((((int)(($l56 <= $t172))) === 0))) { goto B614; }
$t174 = namespace\__loadF64($l20 + 13224);
namespace\__storeF64($l20 + 13224, $l56 + $t174);
B614:
F449::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 9184) & 0xFFFFFFFF, $l33, $l31, $l16, $l34, $l35, $l4, $l34, 0, ($l20 + 9440) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l55 = 1;
continue 1;
B507:
if (((F451::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 9440) & 0xFFFFFFFF, $l16, $l34, $l4)) & 1)) { goto B503; }
$l35 = $l34 - $l40;
$l27 = (namespace\__loadI328U($l20 + 13350));
$t178 = namespace\__loadI32($l20 + 13304);
if (((($l7 & ((int)(($t178 === 0)))) !== 1))) { goto B633; }
if (($l27 & 1)) { goto B632; }
B633:
if (($l27 & 1)) { goto B502; }
if (((F452::run($l4)) & 1)) { goto B502; }
$t184 = namespace\f440(($l20 + 9856) & 0xFFFFFFFF);
if (((((int)(($l35 > ($t184 + (0.02))))) === 0))) { goto B631; }
F453::run(($l20 + 9856) & 0xFFFFFFFF);
goto B502;
B632:
if ((($l39 === 0))) { goto B652; }
$l35 = (F450::run($l36, $l35));
goto B651;
B652:
$l35 = $l54 + $l35;
B651:
$t188 = namespace\f440(($l20 + 9856) & 0xFFFFFFFF);
if (((((int)(($l35 <= $t188))) === 0))) { goto B503; }
$t190 = namespace\__loadF64($l20 + 13224);
namespace\__storeF64($l20 + 13224, $l35 + $t190);
goto B503;
B631:
if (((((int)(($l35 > (0.0)))) === 0))) { goto B668; }
$t192 = namespace\__loadF64($l20 + 13224);
namespace\__storeF64($l20 + 13224, $l35 + $t192);
goto B502;
B668:
if (((((int)(($l35 < (0.0)))) === 0))) { goto B502; }
$l40 = (namespace\__loadF64($l20 + 13224));
$l35 = $l35 + $l40;
if ((($l40 < (0.0)))) { goto B680; }
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B683; }
if ((($l35 != (0.0)))) { goto B680; }
B683:
$l35 = 0.0;
B680:
namespace\__storeF64($l20 + 13224, $l35);
goto B502;
B506:
namespace\f150($l19, $l30, $l21);
namespace\__storeI6432(0 + 1299352, $l38);
goto B244;
B505:
namespace\f48(1044859678, 327);
namespace\__trap();
B504:
namespace\f48(1044859678, 342);
namespace\__trap();
B503:
$l55 = 1;
B502:
$t198 = namespace\__loadF64($l20 + 9208);
$l40 = $l34 + $t198;
B501:
if (((namespace\__loadI328U($l20 + 13350)))) { goto B710; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B709; }
if ((((namespace\__loadI328U((($l41 + $l17) & 0xFFFFFFFF))) !== 1))) { goto B710; }
if (((F452::run($l4)) & 1)) { goto B710; }
$l34 = (F454::run($l29, $l30, $l53, $l52, $l51, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42));
if (((((int)(($l34 > (0.0)))) === 0))) { goto B710; }
$t208 = namespace\f440(($l20 + 9856) & 0xFFFFFFFF);
if (((((int)(($l34 > ($t208 + (0.02))))) === 0))) { goto B710; }
$t210 = F455::run(($l20 + 9856) & 0xFFFFFFFF);
if (((((int)(($l34 <= ($t210 + (0.02))))) === 0))) { goto B710; }
F453::run(($l20 + 9856) & 0xFFFFFFFF);
B710:
F441::run(($l20 + 9856) & 0xFFFFFFFF, ($l20 + 9184) & 0xFFFFFFFF, ($l22 & 16) ? (0.0) : $l33, $l2, $l3, $l11, $l12, $l13);
$t212 = namespace\__loadI6432U($l20 + 13304);
F456::run(($l20 + 9856) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t212);
continue 1;
B709:
break;
}
namespace\f48(1044859678, 605);
namespace\__trap();
B244:
$l1 = ($l20 + 12696) & 0xFFFFFFFF;
F457::run(($l20 + 9856) & 0xFFFFFFFF);
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l20 + 13136)) === 0))) { goto B747; }
if (((namespace\__loadI328U($l20 + 13351)) & 1)) { goto B747; }
if ((($l27 > 999))) { goto B747; }
$l27 = ($l27 + 1) & 0xFFFFFFFF;
F453::run(($l20 + 9856) & 0xFFFFFFFF);
continue 1;
}
B747:
$l29 = (namespace\__loadI64($l20 + 12728));
$l28 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
if (((($l29 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B765; }
$l7 = ($l20 + 12720) & 0xFFFFFFFF;
if (((($l29 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B773; }
$t221 = namespace\__loadI328U($l20 + 13356);
$t222 = namespace\__loadI64($l20 + 13272);
if (((((($t221 ^ 1) | ((int)(!(($l28 ^ \PHP_INT_MIN) < ($t222 ^ \PHP_INT_MIN))))) & 1) === 0))) { goto B773; }
$l27 = ((namespace\__loadI32($l20 + 12720)) + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l27 + 600) & 0xFFFFFFFF))) !== 0))) { goto B773; }
if ((!(($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B772; }
if ((((namespace\__loadI64((($l27 + 744) & 0xFFFFFFFF))) !== 0))) { goto B773; }
if (((namespace\__loadI328U($l27 + 916)))) { goto B773; }
F458::run(($l20 + 4656) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l20 + 4656)))) { goto B795; }
namespace\__copy($__bloodpdfEngineM, ($l20 + 8264) & 0xFFFFFFFF, ($l20 + 4664) & 0xFFFFFFFF, 920);
goto B794;
B795:
F459::run(($l20 + 8264) & 0xFFFFFFFF, $l8, $l9);
B794:
F460::run(($l20 + 8264) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l20 + 12728));
B773:
namespace\__storeI32($l20 + 13328, 0);
F456::run(($l20 + 9856) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l29);
$l29 = 0;
$l27 = 0;
$l28 = 0;
$l3 = (namespace\__loadI64($l20 + 12728));
if ((($l3 === 0))) { goto B813; }
namespace\f73(($l20 + 16) & 0xFFFFFFFF, 0, 0, 0, 24, $l3, 0, 2089719357);
$l29 = (namespace\__loadI64($l20 + 12728));
$l27 = (namespace\__loadI32($l20 + 16));
$l28 = (namespace\__loadI64($l20 + 32));
B813:
$l22 = ($l20 + 13128) & 0xFFFFFFFF;
namespace\__store24($l20 + 8240, $l28, 0, $l27);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B831; }
$l27 = (namespace\f69(($l20 + 8240) & 0xFFFFFFFF, 24, 2089719357));
namespace\__zero24($l27);
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
continue 1;
}
B831:
$l4 = ($l20 + 8168) & 0xFFFFFFFF;
$l31 = ($l20 + 12568) & 0xFFFFFFFF;
$l8 = ($l20 + 12816) & 0xFFFFFFFF;
$l19 = ($l20 + 12864) & 0xFFFFFFFF;
$l29 = 0;
$l27 = 0;
$l16 = (namespace\__loadI32($l20 + 8240));
$l3 = (namespace\__loadI64($l20 + 8248));
$l28 = (namespace\__loadI64($l20 + 12872));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l29))) { goto B858; }
$t246 = namespace\__loadI64($l20 + 12872);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t246 ^ \PHP_INT_MIN)))) { goto B857; }
$l17 = ((namespace\__loadI32($l20 + 12864)) + $l27) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32((($l17 + 60) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B866; }
$t251 = namespace\__loadI32($l20 + 12816);
$l30 = (namespace\__loadI64($l20 + 12824));
F461::run(($l20 + 8160) & 0xFFFFFFFF, $l17, $l31, (($l30 === 0)) ? 1299584 : $t251, $l30);
if ((((namespace\__loadI328U($l20 + 8160)) === 0))) { goto B866; }
$t255 = namespace\f69(($l16 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 72, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t255, $l4, 72);
B866:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l27 = ($l27 + 64) & 0xFFFFFFFF;
continue 1;
}
B858:
namespace\__fill($__bloodpdfEngineM, ($l20 + 4656) & 0xFFFFFFFF, 0, 128);
if ((((namespace\__loadI64($l20 + 12824)) === 0))) { goto B890; }
F375::run(($l20 + 4632) & 0xFFFFFFFF, $l31);
$l3 = (namespace\__loadI64($l20 + 4648));
$l30 = (namespace\__loadI64($l20 + 4640));
$l29 = $l30;
$l2 = (namespace\__loadI32($l20 + 4632));
$l27 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B903; }
$t262 = namespace\__loadI64($l20 + 12824);
$l17 = (namespace\__loadI32((($l27 + 24) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($t262 ^ \PHP_INT_MIN)))) { goto B908; }
$l28 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l20 + 4624, $l28);
namespace\__storeI64($l20 + 4616, (namespace\__loadI64($l27 + 8)));
namespace\__storeI64($l20 + 4608, (namespace\__loadI64($l27)));
if ((($l28 > 0))) { goto B922; }
if ((($l28 !== -5764607523034234880))) { goto B921; }
B922:
namespace\f115(($l20 + 4608) & 0xFFFFFFFF);
B921:
$l17 = ((namespace\__loadI32((((namespace\__loadI32($l20 + 12816)) + (($l17 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8)) + 1) & 0xFFFFFFFF;
if ((($l17 === 0))) { goto B889; }
$t273 = namespace\__loadI32($l20 + 4608);
$t274 = namespace\__loadI32($l20 + 4612);
$t275 = namespace\__loadI64($l20 + 4616);
$t276 = namespace\__loadI64($l20 + 4624);
F338::run(($l20 + 4656) & 0xFFFFFFFF, $t273, $t274, $t275, $t276, $l17);
B908:
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
B903:
F376::run($l2, $l30, $l3);
B890:
F462::run(($l20 + 9856) & 0xFFFFFFFF);
$l27 = ($l20 + 12248) & 0xFFFFFFFF;
F310::run($l27);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 168);
$t277 = namespace\__loadI32($l20 + 12744);
$t278 = namespace\__loadI64($l20 + 12752);
$t279 = namespace\__loadI64($l20 + 12760);
F463::run($t277, $t278, $t279);
namespace\__zero24($l20 + 12744);
$l27 = ($l20 + 12768) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 12784)) < 1))) { goto B960; }
namespace\f64($l27);
B960:
namespace\__zero24($l27);
$t282 = namespace\__loadI32($l20 + 12792);
$t283 = namespace\__loadI64($l20 + 12800);
$t284 = namespace\__loadI64($l20 + 12808);
F464::run($t282, $t283, $t284);
namespace\__zero24($l20 + 12792);
if ((((namespace\__loadI64($l20 + 12832)) === 0))) { goto B976; }
namespace\f80((namespace\__loadI6432U($l20 + 12816)));
B976:
namespace\__zero24($l8);
$t288 = namespace\__loadI32($l20 + 12864);
$t289 = namespace\__loadI64($l20 + 12872);
$t290 = namespace\__loadI64($l20 + 12880);
F299::run($t288, $t289, $t290);
namespace\__zero24($l19);
$t291 = namespace\__loadI32($l20 + 12936);
$t292 = namespace\__loadI64($l20 + 12944);
$t293 = namespace\__loadI64($l20 + 12952);
F465::run($t291, $t292, $t293);
namespace\__zero24($l20 + 12936);
if ((((namespace\__loadI328U($l20 + 10520)) !== 1))) { goto B1000; }
F429::run($l6);
B1000:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 664);
$t296 = namespace\__loadI32($l20 + 12960);
$t297 = namespace\__loadI64($l20 + 12968);
$t298 = namespace\__loadI64($l20 + 12976);
F466::run($t296, $t297, $t298);
namespace\__zero24($l20 + 12960);
$t299 = namespace\__loadI32($l20 + 12984);
$t300 = namespace\__loadI64($l20 + 12992);
$t301 = namespace\__loadI64($l20 + 13000);
F467::run($t299, $t300, $t301);
namespace\__zero24($l20 + 12984);
$t302 = namespace\__loadI32($l20 + 13008);
$t303 = namespace\__loadI64($l20 + 13016);
$t304 = namespace\__loadI64($l20 + 13024);
F468::run($t302, $t303, $t304);
namespace\__zero24($l20 + 13008);
$t305 = namespace\__loadI32($l20 + 13032);
$t306 = namespace\__loadI64($l20 + 13040);
$t307 = namespace\__loadI64($l20 + 13048);
F469::run($t305, $t306, $t307);
namespace\__zero24($l20 + 13032);
$l27 = ($l20 + 13056) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 13072)) === 0))) { goto B1036; }
namespace\f80((namespace\__loadI6432U($l20 + 13056)));
B1036:
namespace\__zero24($l27);
$t311 = namespace\__loadI32($l20 + 13080);
$t312 = namespace\__loadI64($l20 + 13088);
$t313 = namespace\__loadI64($l20 + 13096);
F470::run($t311, $t312, $t313);
namespace\__zero24($l20 + 13080);
$t314 = namespace\__loadI32($l20 + 13104);
$t315 = namespace\__loadI64($l20 + 13112);
$t316 = namespace\__loadI64($l20 + 13120);
F434::run($t314, $t315, $t316);
namespace\__zero24($l20 + 13104);
if ((((namespace\__loadI64($l20 + 13144)) === 0))) { goto B1060; }
namespace\f80((namespace\__loadI6432U($l20 + 13128)));
B1060:
namespace\__zero24($l22);
$l27 = ($l20 + 13200) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 13216)) === 0))) { goto B1071; }
namespace\f80((namespace\__loadI6432U($l20 + 13200)));
B1071:
namespace\__zero24($l27);
$l29 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l28 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l3 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l20 + 4416, (namespace\__loadI64($l20 + 8240)));
namespace\__storeI64($l20 + 4424, (namespace\__loadI64($l20 + 8248)));
namespace\__storeI64($l20 + 4432, (namespace\__loadI64($l20 + 8256)));
namespace\__storeI64($l20 + 4392, $l29);
namespace\__storeI64($l20 + 4400, $l28);
namespace\__storeI64($l20 + 4408, $l3);
$l29 = (namespace\__loadI64($l20 + 13280));
namespace\__storeI64($l20 + 4456, (namespace\__loadI64($l20 + 12856)));
namespace\__storeI64($l20 + 4448, (namespace\__loadI64($l20 + 12848)));
namespace\__storeI64($l20 + 4440, (namespace\__loadI64($l20 + 12840)));
namespace\__storeI64($l20 + 12856, 0);
namespace\__storeI64($l20 + 12848, 0);
namespace\__storeI64($l20 + 12840, 0);
namespace\__storeI32($l20 + 4600, (namespace\__loadI32($l20 + 13344)));
$l28 = (namespace\__loadI64($l20 + 13320));
$l55 = ((($l20 + 2688) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l55, $l37, 312);
namespace\__fill($__bloodpdfEngineM, $l37, 0, 312);
$l37 = ($l20 + 3912) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l37, $l5, 200);
namespace\__fill($__bloodpdfEngineM, $l5, 0, 200);
$l7 = ($l20 + 3664) & 0xFFFFFFFF;
$l27 = ($l20 + 11800) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l7, $l27, 248);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 248);
$l3 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
$l30 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 8, 0);
$l21 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l20 + 4480, $l21);
namespace\__storeI64($l20 + 4472, $l30);
namespace\__storeI64($l20 + 4464, $l3);
$l3 = (namespace\__loadI64($l20 + 12912));
namespace\__storeI64($l20 + 12912, 0);
namespace\__storeI64($l20 + 4488, $l3);
$l3 = (namespace\__loadI64($l20 + 12920));
namespace\__storeI64($l20 + 12920, 0);
namespace\__storeI64($l20 + 4496, $l3);
$l3 = (namespace\__loadI64($l20 + 12928));
namespace\__storeI64($l20 + 12928, 0);
namespace\__storeI64($l20 + 4504, $l3);
namespace\__copy($__bloodpdfEngineM, ($l20 + 2688) & 0xFFFFFFFF, ($l20 + 9856) & 0xFFFFFFFF, 664);
namespace\__fill($__bloodpdfEngineM, ($l20 + 9856) & 0xFFFFFFFF, 0, 664);
$l3 = (namespace\__loadI64($l32));
namespace\__storeI64($l32, 0);
$l30 = (namespace\__loadI64($l32 + 8));
namespace\__storeI64($l32 + 8, 0);
$l21 = (namespace\__loadI64($l32 + 16));
namespace\__storeI64($l32 + 16, 0);
namespace\__storeI64($l20 + 4528, (namespace\__loadI64($l20 + 12904)));
namespace\__storeI64($l20 + 4520, (namespace\__loadI64($l20 + 12896)));
namespace\__storeI64($l20 + 4512, (namespace\__loadI64($l20 + 12888)));
namespace\__storeI64($l20 + 12888, 0);
namespace\__storeI64($l20 + 12896, 0);
namespace\__storeI64($l20 + 12904, 0);
namespace\__storeI64($l20 + 4536, $l3);
namespace\__storeI64($l20 + 4544, $l30);
namespace\__storeI64($l20 + 4552, $l21);
$l57 = ($l20 + 4264) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l57, ($l20 + 4656) & 0xFFFFFFFF, 128);
$l58 = ($l20 + 4112) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l58, $l15, 152);
namespace\__fill($__bloodpdfEngineM, $l15, 0, 152);
namespace\__storeI64($l20 + 4592, $l28);
namespace\__storeI64($l20 + 4584, $l29);
namespace\__storeI64($l20 + 4576, (namespace\__loadI64($l20 + 13192)));
namespace\__storeI64($l20 + 4568, (namespace\__loadI64($l20 + 13184)));
namespace\__storeI64($l20 + 4560, (namespace\__loadI64($l20 + 13176)));
namespace\__storeI64($l20 + 13176, 0);
namespace\__storeI64($l20 + 13184, 0);
namespace\__storeI64($l20 + 13192, 0);
F471::run(($l20 + 9856) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l20 + 4584)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B1188; }
F472::run(($l20 + 2688) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l20 + 2688) & 0xFFFFFFFF, 0, 1920);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1194; }
F473::run($l18);
B1194:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 352);
namespace\__storeI328($l0 + 352, 1);
goto B763;
B1188:
$l16 = ($l20 + 4464) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 4544)) !== 0))) { goto B1205; }
F474::run(($l20 + 9856) & 0xFFFFFFFF);
F475::run($l55);
namespace\__copy($__bloodpdfEngineM, $l55, ($l20 + 9856) & 0xFFFFFFFF, 312);
F476::run(($l20 + 9856) & 0xFFFFFFFF);
F477::run($l37);
namespace\__copy($__bloodpdfEngineM, $l37, ($l20 + 9856) & 0xFFFFFFFF, 200);
F478::run(($l20 + 9856) & 0xFFFFFFFF);
F479::run($l7);
namespace\__copy($__bloodpdfEngineM, $l7, ($l20 + 9856) & 0xFFFFFFFF, 248);
$t356 = namespace\__loadI32($l20 + 4464);
$t357 = namespace\__loadI64($l20 + 4472);
$t358 = namespace\__loadI64($l20 + 4480);
F480::run($t356, $t357, $t358);
namespace\__zero24($l16);
B1205:
$l27 = ($l20 + 4392) & 0xFFFFFFFF;
$l29 = (namespace\__loadI64($l20 + 4400));
$l17 = (F330::run($l12, $l13));
$t361 = namespace\__loadI32($l20 + 4560);
$l28 = (namespace\__loadI64($l20 + 4568));
$l4 = (F330::run((($l28 === 0)) ? 1299584 : $t361, $l28));
$l32 = (int)(($l4 > $l17));
$l52 = 0;
$l2 = 0;
$l28 = 0;
if ((($l29 === 0))) { goto B1240; }
F251::run($l20, 160, $l29, 3306154057);
$l52 = (namespace\__loadI64($l20 + 4400));
$l2 = (namespace\__loadI32($l20));
$l28 = (namespace\__loadI64($l20 + 8));
B1240:
$l43 = ($l20 + 4416) & 0xFFFFFFFF;
$l47 = ($l20 + 4440) & 0xFFFFFFFF;
$l59 = ($l20 + 4488) & 0xFFFFFFFF;
$l31 = ($l20 + 4512) & 0xFFFFFFFF;
$l53 = ($l20 + 4536) & 0xFFFFFFFF;
$l45 = ($l20 + 4560) & 0xFFFFFFFF;
$l51 = ($l32) ? $l4 : $l17;
$l32 = ($l29 & 0xFFFFFFFF);
$l41 = (namespace\__loadI32($l20 + 4392));
namespace\__storeI64($l27 + 8, 0);
$l60 = (namespace\__loadI64($l20 + 4408));
namespace\__storeI64($l27 + 16, 0);
namespace\__storeI64($l27, 0);
namespace\__store24($l20 + 2664, $l28, 0, $l2);
namespace\__storeI64($l20 + 2640, 0);
namespace\__storeI64($l20 + 2648, 0);
namespace\__storeI64($l20 + 2656, 0);
namespace\__storeI64($l20 + 2616, 0);
namespace\__storeI64($l20 + 2624, 0);
namespace\__storeI64($l20 + 2632, 0);
$l4 = ($l41 + 920) & 0xFFFFFFFF;
$l22 = ($l20 + 745) & 0xFFFFFFFF;
$l49 = ($l20 + 664) & 0xFFFFFFFF;
$l2 = ($l20 + 688) & 0xFFFFFFFF;
$l39 = (namespace\__loadI3216U($l20 + 306));
$l21 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l52))) { goto B1287; }
$l17 = ($l21 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l20 + 776) & 0xFFFFFFFF, ($l41 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF, 920);
if ((($l60 !== 0))) { goto B1292; }
F481::run(($l20 + 776) & 0xFFFFFFFF);
B1292:
namespace\__copy($__bloodpdfEngineM, ($l20 + 1696) & 0xFFFFFFFF, ($l20 + 776) & 0xFFFFFFFF, 920);
$l29 = (namespace\__loadI64($l20 + 4424));
if (((($l21 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B1286; }
namespace\__storeI3216($l20 + 306, $l39);
namespace\f48(1653077028, 133);
namespace\__trap();
B1287:
namespace\__storeI3216($l20 + 306, $l39);
$t375 = namespace\__loadI32($l20 + 2616);
$t376 = namespace\__loadI64($l20 + 2624);
$t377 = namespace\__loadI64($l20 + 2632);
F376::run($t375, $t376, $t377);
$t378 = namespace\__loadI32($l20 + 2640);
$t379 = namespace\__loadI64($l20 + 2648);
$t380 = namespace\__loadI64($l20 + 2656);
F482::run($t378, $t379, $t380);
$t381 = namespace\__loadI32($l20 + 4416);
$t382 = namespace\__loadI64($l20 + 4424);
$t383 = namespace\__loadI64($l20 + 4432);
F483::run($t381, $t382, $t383);
namespace\__zero24($l43);
$t384 = namespace\__loadI32($l20 + 4464);
$t385 = namespace\__loadI64($l20 + 4472);
$t386 = namespace\__loadI64($l20 + 4480);
F480::run($t384, $t385, $t386);
namespace\__zero24($l16);
$t387 = namespace\__loadI32($l20 + 4488);
$t388 = namespace\__loadI64($l20 + 4496);
$t389 = namespace\__loadI64($l20 + 4504);
F484::run($t387, $t388, $t389);
namespace\__zero24($l59);
$t390 = namespace\__loadI32($l20 + 4512);
$t391 = namespace\__loadI64($l20 + 4520);
$t392 = namespace\__loadI64($l20 + 4528);
F300::run($t390, $t391, $t392);
namespace\__zero24($l31);
$t393 = namespace\__loadI32($l20 + 4536);
$t394 = namespace\__loadI64($l20 + 4544);
$t395 = namespace\__loadI64($l20 + 4552);
F430::run($t393, $t394, $t395);
namespace\__zero24($l53);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1350; }
F473::run($l18);
B1350:
$l29 = (namespace\__loadI64(0 + 1299352));
$l28 = $l29 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l28 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1)))) | ($l29 & -4294967296));
F485::run($l41, ($l41) ? ((($l60 === 0)) ? $l52 : 0) : $l52, $l60);
namespace\__storeI6432(0 + 1299352, $l29);
$l29 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
namespace\__storeI64($l25, $l29);
$l29 = (namespace\__loadI64($l47 + 8));
namespace\__storeI64($l47 + 8, 0);
namespace\__storeI64($l25 + 8, $l29);
$l29 = (namespace\__loadI64($l47 + 16));
namespace\__storeI64($l47 + 16, 0);
namespace\__storeI64($l25 + 16, $l29);
namespace\__copy($__bloodpdfEngineM, $l24, $l57, 128);
namespace\__fill($__bloodpdfEngineM, $l57, 0, 128);
namespace\__copy($__bloodpdfEngineM, $l0, $l58, 152);
namespace\__fill($__bloodpdfEngineM, $l58, 0, 152);
namespace\__storeI328($l0 + 352, 0);
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l45 + 16)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l45 + 8)));
namespace\__storeI64($l23, (namespace\__loadI64($l45)));
namespace\__storeI64($l45, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI64($l45 + 16, 0);
namespace\__storeI64($l26, (namespace\__loadI64($l20 + 2664)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l20 + 2672)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l20 + 2680)));
F472::run(($l20 + 2688) & 0xFFFFFFFF);
goto B763;
B1286:
$l27 = (namespace\__loadI32($l20 + 4416));
if ((((namespace\__loadI64($l20 + 4432)) !== 0))) { goto B1399; }
namespace\__store24($l20 + 9856, 0, $l29, $l27);
F486::run(($l20 + 9856) & 0xFFFFFFFF, $l29, $l29);
namespace\__storeI32($l20 + 4420, 0);
namespace\__storeI64($l20 + 4432, (namespace\__loadI64($l20 + 9872)));
namespace\__storeI64($l20 + 4424, (namespace\__loadI64($l20 + 9864)));
$l27 = (namespace\__loadI32($l20 + 9856));
namespace\__storeI32($l20 + 4416, $l27);
B1399:
$l27 = ($l27 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l29 = (namespace\__loadI64($l27));
namespace\__storeI64($l27, 0);
$l28 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l27 + 8, 0);
$l3 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l27 + 16, 0);
namespace\__storeI64($l20 + 768, $l3);
namespace\__storeI64($l20 + 760, $l28);
namespace\__storeI64($l20 + 752, $l29);
$l29 = (namespace\__loadI64($l20 + 4496));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B1431; }
$l27 = (namespace\__loadI32($l20 + 4488));
if ((((namespace\__loadI64($l20 + 4504)) !== 0))) { goto B1438; }
namespace\__store24($l20 + 9856, 0, $l29, $l27);
F487::run(($l20 + 9856) & 0xFFFFFFFF, $l29, $l29, 3306154057);
namespace\__storeI32($l20 + 4492, 0);
namespace\__storeI64($l20 + 4504, (namespace\__loadI64($l20 + 9872)));
namespace\__storeI64($l20 + 4496, (namespace\__loadI64($l20 + 9864)));
$l27 = (namespace\__loadI32($l20 + 9856));
namespace\__storeI32($l20 + 4488, $l27);
B1438:
$l27 = ($l27 + ((($l17 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l27));
namespace\__storeI328($l27, 0);
if ((($l17 === 0))) { goto B1431; }
namespace\__copy($__bloodpdfEngineM, ($l20 + 312) & 0xFFFFFFFF, ($l27 + 8) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l20 + 308, (namespace\__loadI3216U($l27 + 161)));
namespace\__storeI328($l20 + 310, (namespace\__loadI328U($l27 + 163)));
$l6 = (namespace\__loadI32($l27 + 156));
$l15 = (namespace\__loadI32($l27 + 152));
$l8 = (namespace\__loadI32($l27 + 148));
$l19 = (namespace\__loadI32($l27 + 144));
$l39 = (namespace\__loadI3216U($l27 + 166));
$l5 = (namespace\__loadI328U($l27 + 165));
$l17 = (namespace\__loadI328U($l27 + 164));
$l1 = (namespace\__loadI328U($l27 + 160));
$l34 = (namespace\__loadF64($l27 + 136));
$l35 = (namespace\__loadF64($l27 + 128));
goto B1430;
B1431:
$l19 = 0;
namespace\__fill($__bloodpdfEngineM, ($l20 + 312) & 0xFFFFFFFF, 0, 120);
$l15 = 1;
$l34 = (namespace\__loadF64($l20 + 2168));
$l35 = (namespace\__loadF64($l20 + 2160));
$l8 = 0;
$l6 = 0;
$l1 = 0;
$l17 = 1;
$l5 = 0;
B1430:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
namespace\__copy($__bloodpdfEngineM, ($l20 + 592) & 0xFFFFFFFF, ($l20 + 312) & 0xFFFFFFFF, 120);
namespace\__storeI3216($l22, (namespace\__loadI3216U($l20 + 308)));
namespace\__storeI328($l22 + 2, (namespace\__loadI328U($l20 + 310)));
namespace\__storeI32($l20 + 732, $l8);
namespace\__storeI32($l20 + 728, $l19);
namespace\__storeI328($l20 + 744, $l1);
namespace\__storeF64($l20 + 720, $l34);
namespace\__storeF64($l20 + 712, $l35);
namespace\__storeI3216($l20 + 750, $l39);
namespace\__storeI328($l20 + 749, $l5);
namespace\__storeI328($l20 + 748, $l17);
namespace\__storeI32($l20 + 736, $l15);
namespace\__storeI32($l20 + 740, $l6);
$t443 = namespace\__loadI32($l20 + 688);
$t444 = namespace\__loadI64($l20 + 696);
$t445 = namespace\__loadI64($l20 + 704);
F402::run($t443, $t444, $t445);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l20 + 768)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l20 + 760)));
namespace\__storeI64($l2, (namespace\__loadI64($l20 + 752)));
$l3 = (namespace\__loadI64($l20 + 2024));
if ((($l3 !== 0))) { goto B1532; }
if (((((F296::run($l9)) & 1) === 0))) { goto B1531; }
B1532:
$l27 = ($l21 & 0xFFFFFFFF);
F488::run($l31, 0);
$l29 = (namespace\__loadI64($l20 + 2368));
if (((((int)(($l29 === 0))) === 0))) { goto B1530; }
$l50 = 0;
namespace\__zero24($l20 + 568);
$l17 = 0;
$l1 = (namespace\__loadI32($l20 + 2640));
$l28 = (namespace\__loadI64($l20 + 2648));
$l29 = 0;
goto B1529;
B1531:
if (((($l17 & 1) === 0))) { goto B1528; }
if (((($l1 & 1) === 0))) { goto B1528; }
F488::run($l31, 0);
F489::run(($l20 + 2688) & 0xFFFFFFFF, ($l20 + 592) & 0xFFFFFFFF, $l31, $l11);
goto B1528;
B1530:
$l1 = (namespace\__loadI32($l20 + 2640));
$l28 = (namespace\__loadI64($l20 + 2648));
$t461 = namespace\__loadI32($l20 + 2360);
F490::run(($l20 + 568) & 0xFFFFFFFF, (($l28 === 0)) ? 1299584 : $l1, $l28, $t461, $l29);
$l50 = (namespace\__loadI64($l20 + 584));
$l17 = (namespace\__loadI32($l20 + 568));
$l29 = (namespace\__loadI64($l20 + 576));
B1529:
namespace\__storeI64($l20 + 560, (namespace\__loadI64($l20 + 3816)));
namespace\__storeI64($l20 + 552, (namespace\__loadI64($l20 + 3792)));
namespace\__storeI64($l20 + 544, (namespace\__loadI64($l20 + 3768)));
namespace\__storeI64($l20 + 536, (namespace\__loadI64($l20 + 3744)));
namespace\__storeI64($l20 + 528, (namespace\__loadI64($l20 + 3896)));
namespace\__storeI64($l20 + 520, (namespace\__loadI64($l20 + 3888)));
namespace\__storeI64($l20 + 512, (namespace\__loadI64($l20 + 3880)));
$l48 = (namespace\__loadI64($l20 + 4472));
$t473 = namespace\__loadI32($l20 + 2016);
$t474 = namespace\__loadI32($l20 + 2616);
$l30 = (namespace\__loadI64($l20 + 2624));
$l6 = (($l30 === 0)) ? 1299584 : $t474;
$t476 = namespace\__loadI32($l20 + 2384);
$l38 = (namespace\__loadI64($l20 + 2392));
$l15 = (($l38 === 0)) ? 1299584 : $t476;
$t478 = namespace\__loadI32($l20 + 2408);
$l46 = (namespace\__loadI64($l20 + 2416));
$l8 = (($l46 === 0)) ? 1299584 : $t478;
F491::run($l18, (($l3 === 0)) ? 1299584 : $t473, $l3, $l27, $l32, $l6, $l30, $l15, $l38, $l8, $l46, $l53, $l55, $l37, $l7, $l16, $l11);
$t480 = namespace\__loadF64($l20 + 2520);
$t481 = namespace\__loadF64($l20 + 2528);
$t482 = namespace\__loadF64($l20 + 2568);
$t483 = namespace\__loadF64($l20 + 2576);
$t484 = (($l28 === 0)) ? 1299584 : $l1;
$l1 = (int)(($l29 === 0));
$t485 = namespace\__loadI32($l20 + 2312);
$t486 = namespace\__loadI64($l20 + 2320);
$t487 = ($l1) ? $l28 : $l29;
$l28 = $t486;
$t488 = namespace\__loadI32($l20 + 2336);
$l3 = (namespace\__loadI64($l20 + 2344));
$t490 = namespace\__loadI32($l20 + 4536);
$l44 = (namespace\__loadI64($l20 + 4544));
F492::run($l31, ($l20 + 776) & 0xFFFFFFFF, $t480, $t481, $t482, $t483, $l27, $l32, $l10, ($l1) ? $t484 : $l17, $t487, (($l28 === 0)) ? 1299584 : $t485, $l28, (($l3 === 0)) ? 1299584 : $t488, $l3, $l11, $l12, $l13, (($l44 === 0)) ? 1299584 : $t490, $l44, $l6, $l30, $l15, $l38, $l8, $l46, $l55, $l37, $l7, $l16);
F482::run($l17, $l29, $l50);
F493::run($l7, ($l20 + 512) & 0xFFFFFFFF);
F494::run($l16, $l48);
namespace\__zero24($l20 + 488);
F495::run($l14, ($l20 + 776) & 0xFFFFFFFF, $l27, $l32, $l51, $l11, $l31, ($l20 + 488) & 0xFFFFFFFF);
$l38 = (namespace\__loadI64($l20 + 504));
$l46 = (namespace\__loadI64($l20 + 496));
$l29 = $l46;
$l1 = (namespace\__loadI32($l20 + 488));
$l27 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B1642; }
namespace\__storeI64($l20 + 480, (namespace\__loadI64($l27 + 24)));
namespace\__storeI64($l20 + 472, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l20 + 464, (namespace\__loadI64($l27 + 8)));
namespace\__storeI64($l20 + 456, (namespace\__loadI64($l27)));
$l28 = (namespace\__loadI64((($l27 + 32) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI64((($l27 + 40) & 0xFFFFFFFF)));
$l30 = (namespace\__loadI64((($l27 + 48) & 0xFFFFFFFF)));
$l17 = (namespace\f249($l2, 72, 3306154057));
namespace\__storeI64($l17 + 56, $l30);
namespace\__storeI64($l17 + 48, $l3);
namespace\__storeI64($l17 + 40, $l28);
namespace\__storeI32($l17 + 64, 0);
namespace\__storeI328($l17 + 32, 0);
namespace\__storeI64($l17 + 24, (namespace\__loadI64($l20 + 480)));
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l20 + 472)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l20 + 464)));
namespace\__storeI64($l17, (namespace\__loadI64($l20 + 456)));
$t508 = namespace\__loadI64($l20 + 696);
namespace\__storeI64($l20 + 696, (\is_int($v64 = $t508 + 1) ? $v64 : namespace\__add64($t508, 1)));
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l27 = ($l27 + 64) & 0xFFFFFFFF;
continue 1;
}
B1642:
$l29 = (namespace\__loadI64(0 + 1299352));
$l28 = $l29 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l28 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1)))) | ($l29 & -4294967296));
F299::run($l1, ($l1) ? ((($l38 === 0)) ? $l46 : 0) : $l46, $l38);
namespace\__storeI6432(0 + 1299352, $l29);
if ((((namespace\__loadI328U($l20 + 748)) !== 1))) { goto B1689; }
F489::run(($l20 + 2688) & 0xFFFFFFFF, ($l20 + 592) & 0xFFFFFFFF, $l31, $l11);
goto B1528;
B1689:
$l29 = (namespace\__loadI64($l31));
namespace\__storeI64($l31, 0);
$l28 = (namespace\__loadI64($l31 + 8));
namespace\__storeI64($l31 + 8, 0);
$l3 = (namespace\__loadI64($l31 + 16));
namespace\__storeI64($l31 + 16, 0);
namespace\__storeI64($l20 + 448, $l3);
namespace\__storeI64($l20 + 440, $l28);
namespace\__storeI64($l20 + 432, $l29);
F496::run($l49, ($l20 + 432) & 0xFFFFFFFF);
B1528:
$t515 = namespace\__loadI32($l20 + 2336);
$l29 = (namespace\__loadI64($l20 + 2344));
$t517 = namespace\__loadI32($l20 + 2408);
$l28 = (namespace\__loadI64($l20 + 2416));
F497::run(($l20 + 2640) & 0xFFFFFFFF, ($l20 + 2616) & 0xFFFFFFFF, (($l29 === 0)) ? 1299584 : $t515, $l29, (($l28 === 0)) ? 1299584 : $t517, $l28);
F460::run(($l20 + 1696) & 0xFFFFFFFF);
$t519 = namespace\__loadI64($l20 + 624);
$l42 = (\is_int($v64 = $l42 + $t519) ? $v64 : namespace\__add64($l42, $t519));
if (((($l42 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B1718; }
namespace\__storeI3216($l20 + 306, $l39);
F399::run(($l20 + 592) & 0xFFFFFFFF);
$t521 = namespace\__loadI32($l20 + 2616);
$t522 = namespace\__loadI64($l20 + 2624);
$t523 = namespace\__loadI64($l20 + 2632);
F376::run($t521, $t522, $t523);
$t524 = namespace\__loadI32($l20 + 2640);
$t525 = namespace\__loadI64($l20 + 2648);
$t526 = namespace\__loadI64($l20 + 2656);
F482::run($t524, $t525, $t526);
$t527 = namespace\__loadI32($l20 + 2664);
$t528 = namespace\__loadI64($l20 + 2672);
$t529 = namespace\__loadI64($l20 + 2680);
F366::run($t527, $t528, $t529);
$t530 = namespace\__loadI32($l20 + 4416);
$t531 = namespace\__loadI64($l20 + 4424);
$t532 = namespace\__loadI64($l20 + 4432);
F483::run($t530, $t531, $t532);
namespace\__zero24($l43);
$t533 = namespace\__loadI32($l20 + 4440);
$t534 = namespace\__loadI64($l20 + 4448);
$t535 = namespace\__loadI64($l20 + 4456);
F367::run($t533, $t534, $t535);
namespace\__zero24($l47);
$t536 = namespace\__loadI32($l20 + 4464);
$t537 = namespace\__loadI64($l20 + 4472);
$t538 = namespace\__loadI64($l20 + 4480);
F480::run($t536, $t537, $t538);
namespace\__zero24($l16);
$t539 = namespace\__loadI32($l20 + 4488);
$t540 = namespace\__loadI64($l20 + 4496);
$t541 = namespace\__loadI64($l20 + 4504);
F484::run($t539, $t540, $t541);
namespace\__zero24($l59);
$t542 = namespace\__loadI32($l20 + 4512);
$t543 = namespace\__loadI64($l20 + 4520);
$t544 = namespace\__loadI64($l20 + 4528);
F300::run($t542, $t543, $t544);
namespace\__zero24($l31);
$t545 = namespace\__loadI32($l20 + 4536);
$t546 = namespace\__loadI64($l20 + 4544);
$t547 = namespace\__loadI64($l20 + 4552);
F430::run($t545, $t546, $t547);
namespace\__zero24($l53);
$t548 = namespace\__loadI32($l20 + 4560);
$t549 = namespace\__loadI64($l20 + 4568);
$t550 = namespace\__loadI64($l20 + 4576);
F364::run($t548, $t549, $t550);
namespace\__zero24($l45);
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B1786; }
F473::run($l18);
B1786:
$l28 = (namespace\__loadI64(0 + 1299352));
$l29 = $l28 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l28 & -4294967296));
if ((($l41 === 0))) { goto B764; }
if ((($l60 === 0))) { goto B764; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l21 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1802; }
$l52 = 0;
goto B764;
B1802:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
F460::run($l4);
$l4 = ($l4 + 920) & 0xFFFFFFFF;
continue 1;
}
B1718:
$t557 = F247::run(($l20 + 2664) & 0xFFFFFFFF, 160, 3306154057);
namespace\__copy($__bloodpdfEngineM, $t557, ($l20 + 592) & 0xFFFFFFFF, 160);
$l4 = ($l4 + 920) & 0xFFFFFFFF;
continue 1;
}
B889:
namespace\f45(1044859678, 856);
namespace\__trap();
B857:
namespace\f48(1044859678, 802);
namespace\__trap();
B772:
namespace\f48(1044859678, 742);
namespace\__trap();
B765:
namespace\f45(1044859678, 710);
namespace\__trap();
B764:
F485::run($l41, $l52, $l60);
namespace\__storeI6432(0 + 1299352, $l29);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 352);
namespace\__storeI328($l0 + 352, 1);
F472::run(($l20 + 2688) & 0xFFFFFFFF);
B763:
$__bloodpdfEngineG0 = ($l20 + 13360) & 0xFFFFFFFF;
}
}
