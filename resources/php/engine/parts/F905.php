<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F905 {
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
$l4 = ($__bloodpdfEngineG0 - 4048) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B27; }
if (($addr = $l0 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B36; }
$l7 = 2294967296;
goto B35;
B36:
$l7 = (namespace\__loadI32($l6 + 3008));
B35:
$l8 = ($l0 + 2496) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B53; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l1 + 80, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
$l10 = 0;
if (($addr = $l5 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B53; }
if (($addr = $l5 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (int)(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 0));
B53:
F906::run(($l4 + 336) & 0xFFFFFFFF, $l8, $l2);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l4 + 4016, $l11);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l4 + 4008, $l12);
if (($addr = $l4 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l4 + 4004, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l4 + 4000, $l13);
$l5 = (namespace\__loadI328S($l6 + 3149));
if ((($l5 === 0))) { goto B89; }
$l9 = $l5;
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > namespace\__s32(0)))) { goto B89; }
$l5 = (int)(($l11 < -6917529027641081856));
if ((((($l5) ? (((($l11 >> 56) & 255)) & 31) : $l12) === 2))) { goto B97; }
$l9 = 0;
goto B89;
B97:
$l9 = 0;
if ((((namespace\__loadI328U((($l5) ? (($l4 + 4000) & 0xFFFFFFFF) : $l13))) !== 104))) { goto B89; }
$l5 = (namespace\__loadI328U(((((($l11 < -6917529027641081856)) ? (($l4 + 4000) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF)));
$l9 = ((((($l5 + 4294967247) & 0xFFFFFFFF) & 255) < 6)) ? (($l5 + 4294967248) & 0xFFFFFFFF) : 0;
B89:
F907::run($l0, $l1, $l2);
$l14 = (namespace\__loadI64((($l6 + 2392) & 0xFFFFFFFF)));
$l15 = (int)(($l14 === 0));
if ((($l15 === 0))) { goto B113; }
$l16 = 0;
$l17 = 0;
goto B26;
B113:
$l18 = (namespace\__loadI32($l6 + 2384));
$l17 = 0;
$l19 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l14))) { goto B26; }
$l20 = ($l18 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l20 + 32));
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = namespace\__mul32((($l22 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l22))) { goto B139; }
$l23 = ((namespace\__loadI32($l20 + 24)) + $l5) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l23)))) { goto B146; }
$l24 = (namespace\__loadI64((($l23 + 24) & 0xFFFFFFFF)));
$t35 = namespace\__loadI64((($l23 + 16) & 0xFFFFFFFF));
$l25 = (int)(($l24 < -6917529027641081856));
$l24 = namespace\__add64((($l25) ? (((($l24 >> 56) & 255)) & 31) : $t35), -17);
if ((((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B146; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$t37 = ($l24 & 0xFFFFFFFF);
if ($t37 === 0) { goto B145; } elseif ($t37 === 1) { goto B140; } else { goto B145; }
B146:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
B145:
break;
}
$t38 = namespace\__loadI32($l23 + 8);
$l17 = ((int)(((namespace\f21(($l25) ? (($l23 + 8) & 0xFFFFFFFF) : $t38, 1061108, 17)) === 0))) | $l17;
continue 1;
B140:
$t40 = namespace\__loadI32($l23 + 8);
$l16 = ((int)(((namespace\f21(($l25) ? (($l23 + 8) & 0xFFFFFFFF) : $t40, 1061146, 18)) === 0))) | $l16;
continue 1;
B139:
break;
}
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
}
B27:
namespace\f48(1183932733, 1);
namespace\__trap();
B26:
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B196; }
if (($addr = $l0 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64((($l5 + 1320) & 0xFFFFFFFF)));
$t47 = namespace\__loadI64((($l5 + 1312) & 0xFFFFFFFF));
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t47) === 0))) { goto B204; }
$t49 = F143::run($l1, ($l0 + 4352) & 0xFFFFFFFF);
B204:
if ((((int)(($l7 !== 2294967296))) | $l10)) { goto B215; }
if (($l9 & 255)) { goto B215; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((($l14 | ((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t53)) !== 0))) { goto B215; }
if ((($l11 < 1))) { goto B188; }
namespace\f64(($l4 + 4000) & 0xFFFFFFFF);
goto B188;
B215:
if ((($l10 === 0))) { goto B232; }
F285::run(($l4 + 3944) & 0xFFFFFFFF, $l8, $l2, 1235160);
if ((((namespace\__loadI328U($l4 + 3944)) === 0))) { goto B195; }
namespace\__storeI64($l4 + 3992, (namespace\__loadI64($l4 + 3968)));
namespace\__storeI64($l4 + 3984, (namespace\__loadI64($l4 + 3960)));
namespace\__storeI64($l4 + 3976, (namespace\__loadI64($l4 + 3952)));
namespace\f65(($l4 + 312) & 0xFFFFFFFF, ($l4 + 3976) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l4 + 328));
namespace\__storeI64($l4 + 3936, $l22);
$l24 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 3928, $l24);
namespace\__storeI64($l4 + 3920, (namespace\__loadI64($l4 + 312)));
if ((((namespace\__loadI64($l4 + 3992)) < 1))) { goto B193; }
namespace\f64(($l4 + 3976) & 0xFFFFFFFF);
goto B193;
B232:
$l24 = 0;
namespace\__storeI64($l4 + 3924, 0);
namespace\__storeI32($l4 + 3920, 1098293);
namespace\__storeI64($l4 + 3932, 0);
namespace\__storeI32($l4 + 3940, 0);
if ((($l11 < 1))) { goto B194; }
namespace\f64(($l4 + 4000) & 0xFFFFFFFF);
goto B194;
B196:
namespace\f48(1183932733, 121);
namespace\__trap();
B195:
$l24 = 0;
namespace\__storeI64($l4 + 3924, 0);
namespace\__storeI32($l4 + 3920, 1098293);
namespace\__storeI64($l4 + 3932, 0);
namespace\__storeI32($l4 + 3940, 0);
$l22 = 0;
goto B193;
B194:
$l22 = 0;
goto B192;
B193:
$l5 = 0;
$l23 = (int)(($l11 < -6917529027641081856));
if ((((($l23) ? (((($l11 >> 56) & 255)) & 31) : $l12) !== 1))) { goto B285; }
$l5 = (int)(((namespace\__loadI328U((($l23) ? (($l4 + 4000) & 0xFFFFFFFF) : $l13))) === 97));
B285:
if ((($l11 < 1))) { goto B292; }
namespace\f64(($l4 + 4000) & 0xFFFFFFFF);
B292:
if ((($l5 === 0))) { goto B192; }
F285::run(($l4 + 3864) & 0xFFFFFFFF, $l8, $l2, 1231032);
if ((((namespace\__loadI328U($l4 + 3864)) === 0))) { goto B191; }
namespace\__storeI64($l4 + 3912, (namespace\__loadI64($l4 + 3888)));
namespace\__storeI64($l4 + 3904, (namespace\__loadI64($l4 + 3880)));
namespace\__storeI64($l4 + 3896, (namespace\__loadI64($l4 + 3872)));
namespace\f65(($l4 + 288) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 3856, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 3848, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 3840, (namespace\__loadI64($l4 + 288)));
if ((((namespace\__loadI64($l4 + 3912)) < 1))) { goto B189; }
namespace\f64(($l4 + 3896) & 0xFFFFFFFF);
goto B189;
B192:
$l21 = (namespace\__loadI64($l3 + 16));
$t83 = namespace\__loadI64($l3 + 8);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t83) === 0))) { goto B190; }
$l21 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 3856, $l21);
namespace\__storeI64($l4 + 3848, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 3840, (namespace\__loadI64($l3)));
if ((($l21 > 0))) { goto B334; }
if ((($l21 !== -5764607523034234880))) { goto B189; }
B334:
namespace\f115(($l4 + 3840) & 0xFFFFFFFF);
goto B189;
B191:
$l21 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 3856, $l21);
namespace\__storeI64($l4 + 3848, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 3840, (namespace\__loadI64($l3)));
if ((($l21 > 0))) { goto B350; }
if ((($l21 !== -5764607523034234880))) { goto B189; }
B350:
namespace\f115(($l4 + 3840) & 0xFFFFFFFF);
goto B189;
B190:
namespace\__storeI64($l4 + 3844, 0);
namespace\__storeI32($l4 + 3840, 1098293);
namespace\__storeI64($l4 + 3852, 0);
namespace\__storeI32($l4 + 3860, 0);
B189:
if ((($l7 !== 2294967296))) { goto B370; }
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l24) !== 0))) { goto B370; }
if (($l9 & 255)) { goto B370; }
$l21 = (namespace\__loadI64($l4 + 3856));
$t99 = namespace\__loadI64($l4 + 3848);
if (((($l14 | ((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t99)) === 0))) { goto B369; }
B370:
$l25 = ($l0 + 4352) & 0xFFFFFFFF;
$l21 = (F143::run($l1, $l25));
$l19 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B365; }
$l5 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B392; }
namespace\__store24($l4 + 4024, 0, $l19, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l19, $l19, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l19 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l19, $l5);
B392:
$l23 = ($l21 & 0xFFFFFFFF);
namespace\__storeI32((($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656, $l7);
if (((((int)((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l24) === 0))) === 0))) { goto B368; }
if ((($l22 < 1))) { goto B367; }
namespace\f64(($l4 + 3920) & 0xFFFFFFFF);
goto B367;
B369:
if ((($l21 < 1))) { goto B420; }
namespace\f64(($l4 + 3840) & 0xFFFFFFFF);
B420:
if ((($l22 < 1))) { goto B188; }
namespace\f64(($l4 + 3920) & 0xFFFFFFFF);
goto B188;
B368:
$l22 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B366; }
$l5 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B436; }
namespace\__store24($l4 + 4024, 0, $l22, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l22, $l22, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l22 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l22, $l5);
B436:
$l20 = ($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l20 + 288) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 304)) < 1))) { goto B457; }
namespace\f64($l5);
B457:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 3936)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 3928)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 3920)));
B367:
$l22 = (namespace\__loadI64($l4 + 3856));
$t128 = namespace\__loadI64($l4 + 3848);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t128) === 0))) { goto B472; }
$l22 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B470; }
$l5 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B484; }
namespace\__store24($l4 + 4024, 0, $l22, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l22, $l22, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l22 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l22, $l5);
B484:
$l20 = ($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l20 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 280)) < 1))) { goto B505; }
namespace\f64($l5);
B505:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 3856)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 3848)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 3840)));
goto B471;
B472:
if ((($l22 < 1))) { goto B471; }
namespace\f64(($l4 + 3840) & 0xFFFFFFFF);
B471:
if (($l15)) { goto B524; }
F908::run(($l4 + 264) & 0xFFFFFFFF, $l8, $l2);
namespace\__storeI32($l4 + 620, 0);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 280)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 272)));
namespace\__storeI32($l4 + 616, (namespace\__loadI32($l4 + 264)));
namespace\f65(($l4 + 240) & 0xFFFFFFFF, ($l4 + 616) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l4 + 256));
$l24 = (namespace\__loadI64($l4 + 248));
$l20 = (namespace\__loadI32($l4 + 244));
$l18 = (namespace\__loadI32($l4 + 240));
if ((((namespace\__loadI64($l4 + 632)) < 1))) { goto B544; }
namespace\f64(($l4 + 616) & 0xFFFFFFFF);
B544:
$l19 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B523; }
$l5 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B556; }
namespace\__store24($l4 + 4024, 0, $l19, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l19, $l19, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l19 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l19, $l5);
B556:
$l5 = ($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l5 + 400)) < 1))) { goto B575; }
namespace\f64(($l5 + 384) & 0xFFFFFFFF);
B575:
namespace\__storeI64($l5 + 400, $l22);
namespace\__storeI64($l5 + 392, $l24);
namespace\__storeI32($l5 + 388, $l20);
namespace\__storeI32($l5 + 384, $l18);
B524:
if (((($l16 & 1) === 0))) { goto B588; }
F909::run(($l4 + 216) & 0xFFFFFFFF, $l0, $l2, 1);
$l19 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B587; }
$l5 = (namespace\__loadI32($l0 + 4352));
$l22 = (namespace\__loadI64($l4 + 232));
$l24 = (namespace\__loadI64($l4 + 224));
$l20 = (namespace\__loadI32($l4 + 220));
$l18 = (namespace\__loadI32($l4 + 216));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B606; }
namespace\__store24($l4 + 4024, 0, $l19, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l19, $l19, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l19 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l19, $l5);
B606:
$l5 = ($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l5 + 424)) < 1))) { goto B625; }
namespace\f64(($l5 + 408) & 0xFFFFFFFF);
B625:
namespace\__storeI64($l5 + 424, $l22);
namespace\__storeI64($l5 + 416, $l24);
namespace\__storeI32($l5 + 412, $l20);
namespace\__storeI32($l5 + 408, $l18);
B588:
if (((($l17 & 1) === 0))) { goto B638; }
F909::run(($l4 + 192) & 0xFFFFFFFF, $l0, $l2, 0);
$l19 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B637; }
$l5 = (namespace\__loadI32($l0 + 4352));
$l22 = (namespace\__loadI64($l4 + 208));
$l24 = (namespace\__loadI64($l4 + 200));
$l20 = (namespace\__loadI32($l4 + 196));
$l18 = (namespace\__loadI32($l4 + 192));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B656; }
namespace\__store24($l4 + 4024, 0, $l19, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l19, $l19, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l19 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l19, $l5);
B656:
$l5 = ($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l5 + 448)) < 1))) { goto B675; }
namespace\f64(($l5 + 432) & 0xFFFFFFFF);
B675:
namespace\__storeI64($l5 + 448, $l22);
namespace\__storeI64($l5 + 440, $l24);
namespace\__storeI32($l5 + 436, $l20);
namespace\__storeI32($l5 + 432, $l18);
B638:
if (((($l9 & 255) === 0))) { goto B188; }
$l22 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B689; }
$l5 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B696; }
namespace\__store24($l4 + 4024, 0, $l22, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l22, $l22, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l22 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l22, $l5);
B696:
namespace\__storeI328((($l5 + ((($l23 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 690, $l9);
F908::run(($l4 + 168) & 0xFFFFFFFF, $l8, $l2);
namespace\__storeI32($l4 + 596, 0);
namespace\__storeI64($l4 + 608, (namespace\__loadI64($l4 + 184)));
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 176)));
namespace\__storeI32($l4 + 592, (namespace\__loadI32($l4 + 168)));
namespace\f65(($l4 + 144) & 0xFFFFFFFF, ($l4 + 592) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l4 + 160));
$l24 = (namespace\__loadI64($l4 + 152));
$l20 = (namespace\__loadI32($l4 + 148));
$l18 = (namespace\__loadI32($l4 + 144));
if ((((namespace\__loadI64($l4 + 608)) < 1))) { goto B733; }
namespace\f64(($l4 + 592) & 0xFFFFFFFF);
B733:
namespace\__storeI64($l4 + 3832, $l22);
namespace\__storeI64($l4 + 3824, $l24);
namespace\__storeI32($l4 + 3820, $l20);
namespace\__storeI32($l4 + 3816, $l18);
if ((((namespace\__loadI64((($l6 + 2632) & 0xFFFFFFFF))) === 0))) { goto B364; }
namespace\__storeI64($l4 + 584, (namespace\__loadI64($l6 + 2640)));
namespace\__storeI64($l4 + 576, (namespace\__loadI64($l6 + 2632)));
namespace\__storeI64($l4 + 568, (namespace\__loadI64($l6 + 2624)));
F910::run(($l4 + 568) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l4 + 584));
$l11 = (namespace\__loadI64($l4 + 576));
$l16 = (namespace\__loadI32($l4 + 568));
namespace\__copy($__bloodpdfEngineM, ($l4 + 664) & 0xFFFFFFFF, $l6, 3152);
F130::run(($l4 + 664) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 644, 0);
namespace\__storeI32($l4 + 640, 1098293);
namespace\__storeI64($l4 + 652, 0);
namespace\__storeI32($l4 + 660, 0);
$l22 = $l11;
$l5 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B773; }
if (((namespace\__loadI328U($l5)))) { goto B770; }
$l24 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t224 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l20 = (int)(($l24 < -6917529027641081856));
$l24 = ($l20) ? (((($l24 >> 56) & 255)) & 31) : $t224;
$l19 = (\is_int($v64 = $l24 + -17) ? $v64 : namespace\__add64($l24, -17));
if ((!((1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B772; }
if ((($l24 !== 11))) { goto B771; }
$l18 = ($l5 + 8) & 0xFFFFFFFF;
$t227 = namespace\__loadI32($l18);
if (((namespace\f21(($l20) ? $l18 : $t227, 1061071, 11)))) { goto B770; }
$t230 = namespace\__loadI32($l4 + 3816);
$l24 = (namespace\__loadI64($l4 + 3832));
$l20 = (int)(($l24 < -6917529027641081856));
$t232 = namespace\__loadI64($l4 + 3824);
F88::run(($l4 + 640) & 0xFFFFFFFF, ($l20) ? (($l4 + 3816) & 0xFFFFFFFF) : $t230, ($l20) ? (((($l24 >> 56) & 255)) & 31) : $t232, 2367865467);
goto B769;
B773:
namespace\f888(($l4 + 664) & 0xFFFFFFFF);
F911::run($l16, $l11, $l12);
if ((((namespace\__loadI64($l4 + 3832)) < 1))) { goto B804; }
namespace\f64(($l4 + 3816) & 0xFFFFFFFF);
B804:
namespace\f65(($l4 + 8) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l4 + 24));
$l24 = (namespace\__loadI64($l4 + 16));
$l20 = (namespace\__loadI32($l4 + 12));
$l18 = (namespace\__loadI32($l4 + 8));
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B364; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
goto B364;
B772:
$t241 = ($l19 & 0xFFFFFFFF);
if ($t241 === 0) { goto B825; } elseif ($t241 === 1) { goto B826; } else { goto B825; }
B826:
$l18 = ($l5 + 8) & 0xFFFFFFFF;
$t242 = namespace\__loadI32($l18);
if (((namespace\f21(($l20) ? $l18 : $t242, 1061146, 18)))) { goto B770; }
F909::run(($l4 + 72) & 0xFFFFFFFF, $l0, $l2, 1);
$l24 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 560, $l24);
$l19 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 552, $l19);
$l18 = (namespace\__loadI32($l4 + 76));
namespace\__storeI32($l4 + 548, $l18);
$l20 = (namespace\__loadI32($l4 + 72));
namespace\__storeI32($l4 + 544, $l20);
$l14 = (namespace\__loadI64($l4 + 656));
$t250 = namespace\__loadI64($l4 + 648);
if ((((int)(($l14 !== (PHP_INT_MIN)))) & ((int)((($l14 | $t250) !== 0))))) { goto B848; }
if ((namespace\__ltu64(-6917529027641081857, $l24))) { goto B848; }
namespace\__storeI64($l4 + 656, $l24);
namespace\__storeI64($l4 + 648, $l19);
namespace\__storeI32($l4 + 644, $l18);
namespace\__storeI32($l4 + 640, $l20);
goto B769;
B848:
$l18 = (int)(($l24 < -6917529027641081856));
F88::run(($l4 + 640) & 0xFFFFFFFF, ($l18) ? (($l4 + 544) & 0xFFFFFFFF) : $l20, ($l18) ? (((($l24 >> 56) & 255)) & 31) : $l19, 2367865467);
if ((($l24 < 1))) { goto B769; }
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B769; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
goto B769;
B825:
$l18 = ($l5 + 8) & 0xFFFFFFFF;
$t256 = namespace\__loadI32($l18);
if (((namespace\f21(($l20) ? $l18 : $t256, 1061108, 17)))) { goto B770; }
F909::run(($l4 + 96) & 0xFFFFFFFF, $l0, $l2, 0);
$l24 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 536, $l24);
$l19 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 528, $l19);
$l18 = (namespace\__loadI32($l4 + 100));
namespace\__storeI32($l4 + 524, $l18);
$l20 = (namespace\__loadI32($l4 + 96));
namespace\__storeI32($l4 + 520, $l20);
$l14 = (namespace\__loadI64($l4 + 656));
$t264 = namespace\__loadI64($l4 + 648);
if ((((int)(($l14 !== (PHP_INT_MIN)))) & ((int)((($l14 | $t264) !== 0))))) { goto B890; }
if ((namespace\__ltu64(-6917529027641081857, $l24))) { goto B890; }
namespace\__storeI64($l4 + 656, $l24);
namespace\__storeI64($l4 + 648, $l19);
namespace\__storeI32($l4 + 644, $l18);
namespace\__storeI32($l4 + 640, $l20);
goto B769;
B890:
$l18 = (int)(($l24 < -6917529027641081856));
F88::run(($l4 + 640) & 0xFFFFFFFF, ($l18) ? (($l4 + 520) & 0xFFFFFFFF) : $l20, ($l18) ? (((($l24 >> 56) & 255)) & 31) : $l19, 2367865467);
if ((($l24 < 1))) { goto B769; }
if ((((namespace\__loadI64($l4 + 536)) < 1))) { goto B769; }
namespace\f64(($l4 + 520) & 0xFFFFFFFF);
goto B769;
B771:
if ((($l24 !== 24))) { goto B770; }
$l18 = ($l5 + 8) & 0xFFFFFFFF;
$t271 = namespace\__loadI32($l18);
if (((namespace\f21(($l20) ? $l18 : $t271, 1061083, 24)))) { goto B770; }
F824::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 3816) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 512, $l24);
$l19 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 504, $l19);
$l18 = (namespace\__loadI32($l4 + 124));
namespace\__storeI32($l4 + 500, $l18);
$l20 = (namespace\__loadI32($l4 + 120));
namespace\__storeI32($l4 + 496, $l20);
$l14 = (namespace\__loadI64($l4 + 656));
$t279 = namespace\__loadI64($l4 + 648);
if ((((int)(($l14 !== (PHP_INT_MIN)))) & ((int)((($l14 | $t279) !== 0))))) { goto B934; }
if ((namespace\__ltu64(-6917529027641081857, $l24))) { goto B934; }
namespace\__storeI64($l4 + 656, $l24);
namespace\__storeI64($l4 + 648, $l19);
namespace\__storeI32($l4 + 644, $l18);
namespace\__storeI32($l4 + 640, $l20);
goto B769;
B934:
$l18 = (int)(($l24 < -6917529027641081856));
F88::run(($l4 + 640) & 0xFFFFFFFF, ($l18) ? (($l4 + 496) & 0xFFFFFFFF) : $l20, ($l18) ? (((($l24 >> 56) & 255)) & 31) : $l19, 2367865467);
if ((($l24 < 1))) { goto B769; }
if ((((namespace\__loadI64($l4 + 512)) < 1))) { goto B769; }
namespace\f64(($l4 + 496) & 0xFFFFFFFF);
goto B769;
B770:
namespace\__copy($__bloodpdfEngineM, ($l4 + 384) & 0xFFFFFFFF, $l5, 112);
F912::run(($l4 + 384) & 0xFFFFFFFF);
namespace\f70(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 112, 2367865467);
$l24 = (namespace\__loadI64($l4 + 64));
$l20 = (namespace\__loadI32($l4 + 56));
namespace\__copy($__bloodpdfEngineM, $l20, ($l4 + 384) & 0xFFFFFFFF, 112);
F913::run(($l4 + 32) & 0xFFFFFFFF, $l0, ($l4 + 664) & 0xFFFFFFFF, $l20, 1, $l2);
namespace\__storeI64($l4 + 376, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 368, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l4 + 32)));
F911::run($l20, 1, $l24);
$l24 = (namespace\__loadI64($l4 + 376));
$l19 = (namespace\__loadI64($l4 + 656));
$t292 = namespace\__loadI64($l4 + 648);
if ((((int)(($l19 !== (PHP_INT_MIN)))) & ((int)((($l19 | $t292) !== 0))))) { goto B976; }
if ((namespace\__ltu64(-6917529027641081857, $l24))) { goto B976; }
namespace\__storeI64($l4 + 656, $l24);
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 360)));
goto B769;
B976:
$t297 = namespace\__loadI32($l4 + 360);
$l20 = (int)(($l24 < -6917529027641081856));
$t298 = namespace\__loadI64($l4 + 368);
F88::run(($l4 + 640) & 0xFFFFFFFF, ($l20) ? (($l4 + 360) & 0xFFFFFFFF) : $t297, ($l20) ? (((($l24 >> 56) & 255)) & 31) : $t298, 2367865467);
if ((($l24 < 1))) { goto B769; }
if ((((namespace\__loadI64($l4 + 376)) < 1))) { goto B769; }
namespace\f64(($l4 + 360) & 0xFFFFFFFF);
B769:
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B689:
namespace\f48(1183932733, 297);
namespace\__trap();
B637:
namespace\f48(1183932733, 281);
namespace\__trap();
B587:
namespace\f48(1183932733, 268);
namespace\__trap();
B523:
namespace\f48(1183932733, 254);
namespace\__trap();
B470:
namespace\f48(1183932733, 244);
namespace\__trap();
B366:
namespace\f48(1183932733, 232);
namespace\__trap();
B365:
namespace\f48(1183932733, 221);
namespace\__trap();
B364:
$l19 = (namespace\__loadI64($l0 + 4360));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B1028; }
$l5 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B1035; }
namespace\__store24($l4 + 4024, 0, $l19, $l5);
namespace\f144(($l4 + 4024) & 0xFFFFFFFF, $l19, $l19, 2367865467);
$l5 = (namespace\__loadI32($l4 + 4024));
$l21 = (namespace\__loadI64($l4 + 4032));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l4 + 4040)), $l21, $l5);
B1035:
$l23 = (($l23 * 696) & 0xFFFFFFFF);
$l5 = ($l5 + $l23) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l5 + 376)) < 1))) { goto B1054; }
namespace\f64(($l5 + 360) & 0xFFFFFFFF);
B1054:
namespace\__storeI64($l5 + 376, $l22);
namespace\__storeI64($l5 + 368, $l24);
namespace\__storeI32($l5 + 364, $l20);
namespace\__storeI32($l5 + 360, $l18);
$t312 = namespace\__loadI32($l25);
$t313 = namespace\__loadI328U($l6 + 3142);
namespace\__storeI328((($t312 + $l23) & 0xFFFFFFFF) + 689, $t313);
goto B188;
B1028:
namespace\f48(1183932733, 403);
namespace\__trap();
B188:
$__bloodpdfEngineG0 = ($l4 + 4048) & 0xFFFFFFFF;
}
}
