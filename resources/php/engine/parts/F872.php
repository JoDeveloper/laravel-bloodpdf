<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F872 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l4 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l6 = $l5;
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B29; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B39; }
$l8 = 2294967296;
goto B38;
B39:
$l8 = (namespace\__loadI32($l7 + 2984));
B38:
$l9 = ($l0 + 1472) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B56; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l1 + 80, (namespace\__loadI32((($l12 + 20) & 0xFFFFFFFF))));
$l11 = 0;
if ((((namespace\__loadI328U((($l12 + 26) & 0xFFFFFFFF))) !== 1))) { goto B56; }
$l11 = (int)(((namespace\__loadI32((($l12 + 16) & 0xFFFFFFFF))) !== 0));
B56:
F873::run(($l4 + 328) & 0xFFFFFFFF, $l9, $l2);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l4 + 3984, $l13);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l4 + 3976, $l14);
if (($addr = $l4 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l4 + 3972, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l4 + 3968, $l15);
$l12 = (namespace\__loadI328S($l7 + 3125));
if ((($l12 === 0))) { goto B89; }
$l10 = $l12;
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > namespace\__s32(0)))) { goto B89; }
$l12 = (int)(($l13 < -6917529027641081856));
if ((((($l12) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 2))) { goto B97; }
$l10 = 0;
goto B89;
B97:
$l10 = 0;
if ((((namespace\__loadI328U((($l12) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15))) !== 104))) { goto B89; }
$l12 = (namespace\__loadI328U(((((($l13 < -6917529027641081856)) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15) + 1) & 0xFFFFFFFF)));
$l10 = ((((($l12 + 4294967247) & 0xFFFFFFFF) & 255) < 6)) ? (($l12 + 4294967248) & 0xFFFFFFFF) : 0;
B89:
$l16 = (namespace\__loadI64((($l7 + 2368) & 0xFFFFFFFF)));
$l17 = (int)(($l16 === 0));
if ((($l17 === 0))) { goto B112; }
$l18 = 0;
$l19 = 0;
goto B28;
B112:
$l20 = (namespace\__loadI32($l7 + 2360));
$l19 = 0;
$l21 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l16))) { goto B28; }
$l12 = ($l20 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64((($l12 + 32) & 0xFFFFFFFF)));
$l23 = 0;
$l24 = ($l12 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = namespace\__mul32((($l23 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l23))) { goto B139; }
$l25 = ((namespace\__loadI32($l24)) + $l12) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l25)))) { goto B146; }
$l26 = (namespace\__loadI64((($l25 + 24) & 0xFFFFFFFF)));
$t35 = namespace\__loadI64((($l25 + 16) & 0xFFFFFFFF));
$l27 = (int)(($l26 < -6917529027641081856));
$l26 = namespace\__add64((($l27) ? (((($l26 >> 56) & 255)) & 31) : $t35), -17);
if ((((1 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B146; }
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$t37 = ($l26 & 0xFFFFFFFF);
if ($t37 === 0) { goto B145; } elseif ($t37 === 1) { goto B140; } else { goto B145; }
B146:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
B145:
break;
}
$t38 = namespace\__loadI32($l25 + 8);
$l19 = ((int)(((namespace\f21(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t38, 1060304, 17)) === 0))) | $l19;
continue 1;
B140:
$t40 = namespace\__loadI32($l25 + 8);
$l18 = ((int)(((namespace\f21(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t40, 1060342, 18)) === 0))) | $l18;
continue 1;
B139:
break;
}
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B29:
namespace\f48(1183932733, 1);
namespace\__trap();
B28:
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l6 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B196; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64((($l12 + 1320) & 0xFFFFFFFF)));
$t46 = namespace\__loadI64((($l12 + 1312) & 0xFFFFFFFF));
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t46) === 0))) { goto B201; }
$t48 = F147::run($l1, ($l0 + 3080) & 0xFFFFFFFF);
B201:
if ((((int)(($l8 !== 2294967296))) | $l11)) { goto B212; }
if (($l10 & 255)) { goto B212; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((($l16 | ((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t52)) !== 0))) { goto B212; }
if ((($l13 < 1))) { goto B188; }
namespace\f64(($l4 + 3968) & 0xFFFFFFFF);
goto B188;
B212:
if ((($l11 === 0))) { goto B229; }
F666::run(($l4 + 3912) & 0xFFFFFFFF, $l9, $l2, 1234920);
if ((((namespace\__loadI328U($l4 + 3912)) === 0))) { goto B195; }
namespace\__storeI64($l4 + 3960, (namespace\__loadI64($l4 + 3936)));
namespace\__storeI64($l4 + 3952, (namespace\__loadI64($l4 + 3928)));
namespace\__storeI64($l4 + 3944, (namespace\__loadI64($l4 + 3920)));
namespace\f65(($l4 + 304) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 3904, $l23);
$l26 = (namespace\__loadI64($l4 + 312));
namespace\__storeI64($l4 + 3896, $l26);
namespace\__storeI64($l4 + 3888, (namespace\__loadI64($l4 + 304)));
if ((((namespace\__loadI64($l4 + 3960)) < 1))) { goto B193; }
namespace\f64(($l4 + 3944) & 0xFFFFFFFF);
goto B193;
B229:
$l26 = 0;
namespace\__storeI64($l4 + 3892, 0);
namespace\__storeI32($l4 + 3888, 1097352);
namespace\__storeI64($l4 + 3900, 0);
namespace\__storeI32($l4 + 3908, 0);
if ((($l13 < 1))) { goto B194; }
namespace\f64(($l4 + 3968) & 0xFFFFFFFF);
goto B194;
B196:
namespace\f48(1183932733, 116);
namespace\__trap();
B195:
$l26 = 0;
namespace\__storeI64($l4 + 3892, 0);
namespace\__storeI32($l4 + 3888, 1097352);
namespace\__storeI64($l4 + 3900, 0);
namespace\__storeI32($l4 + 3908, 0);
$l23 = 0;
goto B193;
B194:
$l23 = 0;
goto B192;
B193:
$l12 = 0;
$l25 = (int)(($l13 < -6917529027641081856));
if ((((($l25) ? (((($l13 >> 56) & 255)) & 31) : $l14) !== 1))) { goto B282; }
$l12 = (int)(((namespace\__loadI328U((($l25) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15))) === 97));
B282:
if ((($l13 < 1))) { goto B289; }
namespace\f64(($l4 + 3968) & 0xFFFFFFFF);
B289:
if ((($l12 === 0))) { goto B192; }
F666::run(($l4 + 3832) & 0xFFFFFFFF, $l9, $l2, 1232176);
if ((((namespace\__loadI328U($l4 + 3832)) === 0))) { goto B191; }
namespace\__storeI64($l4 + 3880, (namespace\__loadI64($l4 + 3856)));
namespace\__storeI64($l4 + 3872, (namespace\__loadI64($l4 + 3848)));
namespace\__storeI64($l4 + 3864, (namespace\__loadI64($l4 + 3840)));
namespace\f65(($l4 + 280) & 0xFFFFFFFF, ($l4 + 3864) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 3824, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 3816, (namespace\__loadI64($l4 + 288)));
namespace\__storeI64($l4 + 3808, (namespace\__loadI64($l4 + 280)));
if ((((namespace\__loadI64($l4 + 3880)) < 1))) { goto B189; }
namespace\f64(($l4 + 3864) & 0xFFFFFFFF);
goto B189;
B192:
$l22 = (namespace\__loadI64($l3 + 16));
$t82 = namespace\__loadI64($l3 + 8);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t82) === 0))) { goto B190; }
$l22 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 3824, $l22);
namespace\__storeI64($l4 + 3816, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 3808, (namespace\__loadI64($l3)));
if ((($l22 > 0))) { goto B331; }
if ((($l22 !== -5764607523034234880))) { goto B189; }
B331:
namespace\f73(($l4 + 3808) & 0xFFFFFFFF);
goto B189;
B191:
$l22 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 3824, $l22);
namespace\__storeI64($l4 + 3816, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 3808, (namespace\__loadI64($l3)));
if ((($l22 > 0))) { goto B347; }
if ((($l22 !== -5764607523034234880))) { goto B189; }
B347:
namespace\f73(($l4 + 3808) & 0xFFFFFFFF);
goto B189;
B190:
namespace\__storeI64($l4 + 3812, 0);
namespace\__storeI32($l4 + 3808, 1097352);
namespace\__storeI64($l4 + 3820, 0);
namespace\__storeI32($l4 + 3828, 0);
B189:
if ((($l8 !== 2294967296))) { goto B367; }
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l26) !== 0))) { goto B367; }
if (($l10 & 255)) { goto B367; }
$l22 = (namespace\__loadI64($l4 + 3824));
$t98 = namespace\__loadI64($l4 + 3816);
if (((($l16 | ((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t98)) === 0))) { goto B366; }
B367:
$l27 = ($l0 + 3080) & 0xFFFFFFFF;
$l22 = (F147::run($l1, $l27));
$l21 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B362; }
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B389; }
namespace\__store24($l4 + 3992, 0, $l21, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l21 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l21, $l12);
B389:
$l25 = ($l22 & 0xFFFFFFFF);
namespace\__storeI32((((($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l8);
if (((((int)((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l26) === 0))) === 0))) { goto B365; }
if ((($l23 < 1))) { goto B364; }
namespace\f64(($l4 + 3888) & 0xFFFFFFFF);
goto B364;
B366:
if ((($l22 < 1))) { goto B417; }
namespace\f64(($l4 + 3808) & 0xFFFFFFFF);
B417:
if ((($l23 < 1))) { goto B188; }
namespace\f64(($l4 + 3888) & 0xFFFFFFFF);
goto B188;
B365:
$l23 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B363; }
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B433; }
namespace\__store24($l4 + 3992, 0, $l23, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l23 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l23, $l12);
B433:
$l24 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l24 + 288) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l24 + 304) & 0xFFFFFFFF))) < 1))) { goto B454; }
namespace\f64($l12);
B454:
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l4 + 3904)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l4 + 3896)));
namespace\__storeI64($l12, (namespace\__loadI64($l4 + 3888)));
B364:
$l23 = (namespace\__loadI64($l4 + 3824));
$t127 = namespace\__loadI64($l4 + 3816);
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t127) === 0))) { goto B469; }
$l23 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B467; }
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B481; }
namespace\__store24($l4 + 3992, 0, $l23, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l23 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l23, $l12);
B481:
$l24 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l24 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l24 + 280) & 0xFFFFFFFF))) < 1))) { goto B502; }
namespace\f64($l12);
B502:
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l4 + 3824)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l4 + 3816)));
namespace\__storeI64($l12, (namespace\__loadI64($l4 + 3808)));
goto B468;
B469:
if ((($l23 < 1))) { goto B468; }
namespace\f64(($l4 + 3808) & 0xFFFFFFFF);
B468:
if (($l17)) { goto B521; }
F673::run(($l4 + 256) & 0xFFFFFFFF, $l9, $l2);
namespace\__storeI32($l4 + 612, 0);
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 616, (namespace\__loadI64($l4 + 264)));
namespace\__storeI32($l4 + 608, (namespace\__loadI32($l4 + 256)));
namespace\f65(($l4 + 232) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 248));
$l26 = (namespace\__loadI64($l4 + 240));
$l20 = (namespace\__loadI32($l4 + 236));
$l3 = (namespace\__loadI32($l4 + 232));
if ((((namespace\__loadI64($l4 + 624)) < 1))) { goto B541; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B541:
$l21 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B520; }
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B553; }
namespace\__store24($l4 + 3992, 0, $l21, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l21 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l21, $l12);
B553:
$l12 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l12 + 384) & 0xFFFFFFFF;
$l1 = ($l12 + 400) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1)) < 1))) { goto B574; }
namespace\f64($l24);
B574:
namespace\__storeI64($l1, $l23);
namespace\__storeI64((($l12 + 392) & 0xFFFFFFFF), $l26);
namespace\__storeI32((($l12 + 388) & 0xFFFFFFFF), $l20);
namespace\__storeI32($l24, $l3);
B521:
if (((($l18 & 1) === 0))) { goto B587; }
F874::run(($l4 + 208) & 0xFFFFFFFF, $l0, $l2, 1);
$l21 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B586; }
$l12 = (namespace\__loadI32($l0 + 3080));
$l23 = (namespace\__loadI64($l4 + 224));
$l26 = (namespace\__loadI64($l4 + 216));
$l20 = (namespace\__loadI32($l4 + 212));
$l18 = (namespace\__loadI32($l4 + 208));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B605; }
namespace\__store24($l4 + 3992, 0, $l21, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l21 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l21, $l12);
B605:
$l12 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l12 + 408) & 0xFFFFFFFF;
$l3 = ($l12 + 424) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3)) < 1))) { goto B626; }
namespace\f64($l24);
B626:
namespace\__storeI64($l3, $l23);
namespace\__storeI64((($l12 + 416) & 0xFFFFFFFF), $l26);
namespace\__storeI32((($l12 + 412) & 0xFFFFFFFF), $l20);
namespace\__storeI32($l24, $l18);
B587:
if (((($l19 & 1) === 0))) { goto B639; }
F874::run(($l4 + 184) & 0xFFFFFFFF, $l0, $l2, 0);
$l21 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B638; }
$l12 = (namespace\__loadI32($l0 + 3080));
$l23 = (namespace\__loadI64($l4 + 200));
$l26 = (namespace\__loadI64($l4 + 192));
$l20 = (namespace\__loadI32($l4 + 188));
$l18 = (namespace\__loadI32($l4 + 184));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B657; }
namespace\__store24($l4 + 3992, 0, $l21, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l21 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l21, $l12);
B657:
$l12 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l12 + 432) & 0xFFFFFFFF;
$l19 = ($l12 + 448) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19)) < 1))) { goto B678; }
namespace\f64($l24);
B678:
namespace\__storeI64($l19, $l23);
namespace\__storeI64((($l12 + 440) & 0xFFFFFFFF), $l26);
namespace\__storeI32((($l12 + 436) & 0xFFFFFFFF), $l20);
namespace\__storeI32($l24, $l18);
B639:
if (((($l10 & 255) === 0))) { goto B188; }
$l23 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B692; }
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B699; }
namespace\__store24($l4 + 3992, 0, $l23, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l23 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l23, $l12);
B699:
namespace\__storeI328((((($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 690) & 0xFFFFFFFF), $l10);
F673::run(($l4 + 160) & 0xFFFFFFFF, $l9, $l2);
namespace\__storeI32($l4 + 588, 0);
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 176)));
namespace\__storeI64($l4 + 592, (namespace\__loadI64($l4 + 168)));
namespace\__storeI32($l4 + 584, (namespace\__loadI32($l4 + 160)));
namespace\f65(($l4 + 136) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 152));
$l26 = (namespace\__loadI64($l4 + 144));
$l24 = (namespace\__loadI32($l4 + 140));
$l20 = (namespace\__loadI32($l4 + 136));
if ((((namespace\__loadI64($l4 + 600)) < 1))) { goto B736; }
namespace\f64(($l4 + 584) & 0xFFFFFFFF);
B736:
namespace\__storeI64($l4 + 3800, $l23);
namespace\__storeI64($l4 + 3792, $l26);
namespace\__storeI32($l4 + 3788, $l24);
namespace\__storeI32($l4 + 3784, $l20);
if ((((namespace\__loadI64((($l7 + 2608) & 0xFFFFFFFF))) === 0))) { goto B361; }
namespace\__storeI64($l4 + 576, (namespace\__loadI64($l7 + 2616)));
namespace\__storeI64($l4 + 568, (namespace\__loadI64($l7 + 2608)));
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l7 + 2600)));
F875::run(($l4 + 560) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 576));
$l13 = (namespace\__loadI64($l4 + 568));
$l18 = (namespace\__loadI32($l4 + 560));
namespace\__copy($__bloodpdfEngineM, ($l4 + 656) & 0xFFFFFFFF, $l7, 3128);
F135::run(($l4 + 656) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 636, 0);
namespace\__storeI32($l4 + 632, 1097352);
namespace\__storeI64($l4 + 644, 0);
namespace\__storeI32($l4 + 652, 0);
$l23 = $l13;
$l12 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B776; }
if (((namespace\__loadI328U($l12)))) { goto B773; }
$l26 = (namespace\__loadI64((($l12 + 24) & 0xFFFFFFFF)));
$t223 = namespace\__loadI64((($l12 + 16) & 0xFFFFFFFF));
$l24 = (int)(($l26 < -6917529027641081856));
$l26 = ($l24) ? (((($l26 >> 56) & 255)) & 31) : $t223;
$l21 = (\is_int($v64 = $l26 + -17) ? $v64 : namespace\__add64($l26, -17));
if ((!((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B775; }
if ((($l26 !== 11))) { goto B774; }
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t226 = namespace\__loadI32($l20);
if (((namespace\f21(($l24) ? $l20 : $t226, 1060267, 11)))) { goto B773; }
$t229 = namespace\__loadI32($l4 + 3784);
$l26 = (namespace\__loadI64($l4 + 3800));
$l24 = (int)(($l26 < -6917529027641081856));
$t231 = namespace\__loadI64($l4 + 3792);
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l24) ? (($l4 + 3784) & 0xFFFFFFFF) : $t229, ($l24) ? (((($l26 >> 56) & 255)) & 31) : $t231, 2367865467);
goto B772;
B776:
namespace\f865(($l4 + 656) & 0xFFFFFFFF);
F876::run($l18, $l13, $l6);
if ((((namespace\__loadI64($l4 + 3800)) < 1))) { goto B807; }
namespace\f64(($l4 + 3784) & 0xFFFFFFFF);
B807:
namespace\f65($l4, ($l4 + 632) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l24 = (namespace\__loadI32($l4 + 4));
$l20 = (namespace\__loadI32($l4));
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B361; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
goto B361;
B775:
$t240 = ($l21 & 0xFFFFFFFF);
if ($t240 === 0) { goto B828; } elseif ($t240 === 1) { goto B829; } else { goto B828; }
B829:
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t241 = namespace\__loadI32($l20);
if (((namespace\f21(($l24) ? $l20 : $t241, 1060342, 18)))) { goto B773; }
F874::run(($l4 + 64) & 0xFFFFFFFF, $l0, $l2, 1);
$l26 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 552, $l26);
$l21 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 544, $l21);
$l20 = (namespace\__loadI32($l4 + 68));
namespace\__storeI32($l4 + 540, $l20);
$l24 = (namespace\__loadI32($l4 + 64));
namespace\__storeI32($l4 + 536, $l24);
$l16 = (namespace\__loadI64($l4 + 648));
$t249 = namespace\__loadI64($l4 + 640);
if ((((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t249) !== 0))))) { goto B851; }
if ((namespace\__ltu64(-6917529027641081857, $l26))) { goto B851; }
namespace\__storeI64($l4 + 648, $l26);
namespace\__storeI64($l4 + 640, $l21);
namespace\__storeI32($l4 + 636, $l20);
namespace\__storeI32($l4 + 632, $l24);
goto B772;
B851:
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 536) & 0xFFFFFFFF) : $l24, ($l20) ? (((($l26 >> 56) & 255)) & 31) : $l21, 2367865467);
if ((($l26 < 1))) { goto B772; }
if ((((namespace\__loadI64($l4 + 552)) < 1))) { goto B772; }
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
goto B772;
B828:
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t255 = namespace\__loadI32($l20);
if (((namespace\f21(($l24) ? $l20 : $t255, 1060304, 17)))) { goto B773; }
F874::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l2, 0);
$l26 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 528, $l26);
$l21 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 520, $l21);
$l20 = (namespace\__loadI32($l4 + 92));
namespace\__storeI32($l4 + 516, $l20);
$l24 = (namespace\__loadI32($l4 + 88));
namespace\__storeI32($l4 + 512, $l24);
$l16 = (namespace\__loadI64($l4 + 648));
$t263 = namespace\__loadI64($l4 + 640);
if ((((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t263) !== 0))))) { goto B893; }
if ((namespace\__ltu64(-6917529027641081857, $l26))) { goto B893; }
namespace\__storeI64($l4 + 648, $l26);
namespace\__storeI64($l4 + 640, $l21);
namespace\__storeI32($l4 + 636, $l20);
namespace\__storeI32($l4 + 632, $l24);
goto B772;
B893:
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 512) & 0xFFFFFFFF) : $l24, ($l20) ? (((($l26 >> 56) & 255)) & 31) : $l21, 2367865467);
if ((($l26 < 1))) { goto B772; }
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B772; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
goto B772;
B774:
if ((($l26 !== 24))) { goto B773; }
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t270 = namespace\__loadI32($l20);
if (((namespace\f21(($l24) ? $l20 : $t270, 1060279, 24)))) { goto B773; }
F877::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 3784) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 504, $l26);
$l21 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 496, $l21);
$l20 = (namespace\__loadI32($l4 + 116));
namespace\__storeI32($l4 + 492, $l20);
$l24 = (namespace\__loadI32($l4 + 112));
namespace\__storeI32($l4 + 488, $l24);
$l16 = (namespace\__loadI64($l4 + 648));
$t278 = namespace\__loadI64($l4 + 640);
if ((((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t278) !== 0))))) { goto B937; }
if ((namespace\__ltu64(-6917529027641081857, $l26))) { goto B937; }
namespace\__storeI64($l4 + 648, $l26);
namespace\__storeI64($l4 + 640, $l21);
namespace\__storeI32($l4 + 636, $l20);
namespace\__storeI32($l4 + 632, $l24);
goto B772;
B937:
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 488) & 0xFFFFFFFF) : $l24, ($l20) ? (((($l26 >> 56) & 255)) & 31) : $l21, 2367865467);
if ((($l26 < 1))) { goto B772; }
if ((((namespace\__loadI64($l4 + 504)) < 1))) { goto B772; }
namespace\f64(($l4 + 488) & 0xFFFFFFFF);
goto B772;
B773:
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l12, 112);
F878::run(($l4 + 376) & 0xFFFFFFFF);
namespace\f75(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 112, 2367865467);
$l26 = (namespace\__loadI64($l4 + 56));
$l24 = (namespace\__loadI32($l4 + 48));
namespace\__copy($__bloodpdfEngineM, $l24, ($l4 + 376) & 0xFFFFFFFF, 112);
F879::run(($l4 + 24) & 0xFFFFFFFF, $l0, ($l4 + 656) & 0xFFFFFFFF, $l24, 1, $l2);
namespace\__storeI64($l4 + 368, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l4 + 24)));
F876::run($l24, 1, $l26);
$l26 = (namespace\__loadI64($l4 + 368));
$l21 = (namespace\__loadI64($l4 + 648));
$t291 = namespace\__loadI64($l4 + 640);
if ((((int)(($l21 !== (PHP_INT_MIN)))) & ((int)((($l21 | $t291) !== 0))))) { goto B979; }
if ((namespace\__ltu64(-6917529027641081857, $l26))) { goto B979; }
namespace\__storeI64($l4 + 648, $l26);
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 360)));
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 352)));
goto B772;
B979:
$t296 = namespace\__loadI32($l4 + 352);
$l24 = (int)(($l26 < -6917529027641081856));
$t297 = namespace\__loadI64($l4 + 360);
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l24) ? (($l4 + 352) & 0xFFFFFFFF) : $t296, ($l24) ? (((($l26 >> 56) & 255)) & 31) : $t297, 2367865467);
if ((($l26 < 1))) { goto B772; }
if ((((namespace\__loadI64($l4 + 368)) < 1))) { goto B772; }
namespace\f64(($l4 + 352) & 0xFFFFFFFF);
B772:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
B692:
namespace\f48(1183932733, 292);
namespace\__trap();
B638:
namespace\f48(1183932733, 276);
namespace\__trap();
B586:
namespace\f48(1183932733, 263);
namespace\__trap();
B520:
namespace\f48(1183932733, 249);
namespace\__trap();
B467:
namespace\f48(1183932733, 239);
namespace\__trap();
B363:
namespace\f48(1183932733, 227);
namespace\__trap();
B362:
namespace\f48(1183932733, 216);
namespace\__trap();
B361:
$l21 = (namespace\__loadI64($l0 + 3088));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1031; }
$l12 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B1038; }
namespace\__store24($l4 + 3992, 0, $l21, $l12);
namespace\f148(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$l12 = (namespace\__loadI32($l4 + 3992));
$l22 = (namespace\__loadI64($l4 + 4000));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 4008)), $l22, $l12);
B1038:
$l0 = (($l25 * 696) & 0xFFFFFFFF);
$l12 = ($l12 + $l0) & 0xFFFFFFFF;
$l25 = ($l12 + 360) & 0xFFFFFFFF;
$l18 = ($l12 + 376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18)) < 1))) { goto B1060; }
namespace\f64($l25);
B1060:
namespace\__storeI64($l18, $l23);
namespace\__storeI64((($l12 + 368) & 0xFFFFFFFF), $l26);
namespace\__storeI32((($l12 + 364) & 0xFFFFFFFF), $l24);
namespace\__storeI32($l25, $l20);
$t311 = namespace\__loadI32($l27);
$t312 = namespace\__loadI328U($l7 + 3118);
namespace\__storeI328((((($t311 + $l0) & 0xFFFFFFFF) + 689) & 0xFFFFFFFF), $t312);
goto B188;
B1031:
namespace\f48(1183932733, 398);
namespace\__trap();
B188:
$__bloodpdfEngineG0 = ($l4 + 4016) & 0xFFFFFFFF;
}
}
