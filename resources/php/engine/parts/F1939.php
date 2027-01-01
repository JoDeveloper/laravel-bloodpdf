<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1939 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 13232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__fill($__bloodpdfEngineM, ($l6 + 3712) & 0xFFFFFFFF, 0, 56);
namespace\__fill($__bloodpdfEngineM, ($l6 + 3608) & 0xFFFFFFFF, 0, 56);
$l7 = ($l0 + 3272) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l0 + 3280));
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l0 + 3272));
$l9 = ((((($l9 << (5 & 31)) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l12 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B38; }
$l13 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
if ((((($l14) ? (((($l13 >> 56) & 255)) & 31) : $t4) !== 8))) { goto B44; }
$t6 = namespace\__loadI32($l9);
if ((((namespace\__loadI64((($l14) ? $l9 : $t6))) === 7310590615319703398))) { goto B43; }
B44:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l9 = ($l9 + 4294967264) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
continue 1;
B43:
break;
}
$l14 = (namespace\__loadI32($l9 + 24));
$l9 = ($l14 + 1) & 0xFFFFFFFF;
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)))) { goto B35; }
if ((((namespace\__loadI64($l0 + 3288)) !== 0))) { goto B68; }
namespace\__store24($l6 + 13152, 0, $l8, $l11);
F1400::run(($l6 + 13152) & 0xFFFFFFFF, $l8, $l8, 3114795723);
$l11 = (namespace\__loadI32($l6 + 13152));
$l12 = (namespace\__loadI64($l6 + 13160));
namespace\__store24($l0 + 3272, (namespace\__loadI64($l6 + 13168)), $l12, $l11);
B68:
namespace\__storeI32((((($l11 + (($l10 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l9);
$l10 = ((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > namespace\__s32(1))) ? $l9 : 1;
goto B37;
B38:
$l9 = ((namespace\__loadI32($l0 + 3636)) + 1) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B36; }
namespace\__storeI32($l0 + 3636, $l9);
namespace\__storeI32($l6 + 13180, 0);
namespace\__storeI32($l6 + 13176, $l9);
namespace\__store24($l6 + 13152, 0, 8, 1057881);
F1721::run($l7, ($l6 + 13152) & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l0 + 3636));
B37:
$t19 = namespace\__loadI64($l0 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B106; }
$t21 = namespace\__loadI32($l0 + 256);
namespace\__copy($__bloodpdfEngineM, ($l6 + 10024) & 0xFFFFFFFF, ($t21 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l6 + 10024) & 0xFFFFFFFF);
$l14 = (namespace\__loadI328U($l6 + 13141));
$l15 = (namespace\__loadI328U($l6 + 13140));
F604::run(($l6 + 88) & 0xFFFFFFFF, ($l0 + 1128) & 0xFFFFFFFF, $l2);
F604::run(($l6 + 72) & 0xFFFFFFFF, ($l0 + 1256) & 0xFFFFFFFF, $l2);
$t24 = namespace\__loadI64($l0 + 264);
$l12 = (namespace\__loadI64($l6 + 88));
$l9 = ((($l12 & 255) === 0)) ? $l4 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B119; }
$l12 = (namespace\__loadI64($l6 + 72));
$t28 = namespace\__loadI32($l0 + 256);
namespace\__copy($__bloodpdfEngineM, ($l6 + 6896) & 0xFFFFFFFF, ($t28 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l6 + 6896) & 0xFFFFFFFF);
$t29 = namespace\__loadI64($l0 + 264);
$l16 = ((($l12 & 255) === 0)) ? $l3 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN)))) { goto B131; }
$t31 = namespace\__loadI32($l0 + 256);
namespace\__copy($__bloodpdfEngineM, ($l6 + 3768) & 0xFFFFFFFF, ($t31 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l6 + 3768) & 0xFFFFFFFF);
$t32 = namespace\__loadI32($l6 + 9040);
$l12 = (namespace\__loadI64($l6 + 9048));
F1940::run(($l6 + 3712) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 1299072 : $t32, $l12, $l2);
namespace\f860(($l6 + 6896) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l6 + 3720));
namespace\__storeI64($l6 + 3720, 0);
namespace\__storeI64($l6 + 3688, $l12);
$l12 = (namespace\__loadI64($l6 + 3728));
namespace\__storeI64($l6 + 3728, 0);
namespace\__storeI64($l6 + 3696, $l12);
$l12 = (namespace\__loadI64($l6 + 3736));
namespace\__storeI64($l6 + 3736, 0);
namespace\__storeI64($l6 + 3704, $l12);
namespace\__storeI64($l6 + 3664, (namespace\__loadI64($l6 + 3744)));
namespace\__storeI64($l6 + 3672, (namespace\__loadI64($l6 + 3752)));
namespace\__storeI64($l6 + 3680, (namespace\__loadI64($l6 + 3760)));
namespace\__storeI64($l6 + 3752, 0);
namespace\__storeI64($l6 + 3760, 0);
namespace\__storeI64($l6 + 3744, 0);
$l4 = (namespace\__loadI328U($l6 + 3713));
$l7 = (namespace\__loadI328U($l6 + 3712));
$t42 = namespace\__loadI32($l6 + 5912);
$l12 = (namespace\__loadI64($l6 + 5920));
F1940::run(($l6 + 3608) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 1299072 : $t42, $l12, $l2);
namespace\f860(($l6 + 3768) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l6 + 3616));
namespace\__storeI64($l6 + 3616, 0);
namespace\__storeI64($l6 + 3584, $l12);
$l12 = (namespace\__loadI64($l6 + 3624));
namespace\__storeI64($l6 + 3624, 0);
namespace\__storeI64($l6 + 3592, $l12);
$l12 = (namespace\__loadI64($l6 + 3632));
namespace\__storeI64($l6 + 3632, 0);
namespace\__storeI64($l6 + 3600, $l12);
namespace\__storeI64($l6 + 3560, (namespace\__loadI64($l6 + 3640)));
namespace\__storeI64($l6 + 3568, (namespace\__loadI64($l6 + 3648)));
namespace\__storeI64($l6 + 3576, (namespace\__loadI64($l6 + 3656)));
namespace\__storeI64($l6 + 3648, 0);
namespace\__storeI64($l6 + 3656, 0);
namespace\__storeI64($l6 + 3640, 0);
$l9 = (namespace\__loadI32($l0 + 3632));
$l17 = (namespace\__loadI64($l0 + 3448));
$l18 = ($l17 & 0xFFFFFFFF);
$l11 = ($l9 + $l18) & 0xFFFFFFFF;
if ((($l11 < $l9))) { goto B195; }
$l9 = (namespace\__loadI328U($l6 + 3609));
$l19 = (namespace\__loadI328U($l6 + 3608));
F691::run(($l6 + 104) & 0xFFFFFFFF, 0, $l3);
namespace\__storeI328($l6 + 321, $l14);
namespace\__storeI328($l6 + 320, $l15);
namespace\__storeI32($l6 + 308, $l10);
namespace\__storeI32($l6 + 304, $l11);
namespace\__storeI328($l6 + 323, $l9);
namespace\__storeI328($l6 + 322, $l4);
namespace\__storeI64($l6 + 312, -1);
namespace\__storeI64($l6 + 208, (namespace\__loadI64($l6 + 3688)));
namespace\__storeI64($l6 + 216, (namespace\__loadI64($l6 + 3696)));
namespace\__storeI64($l6 + 224, (namespace\__loadI64($l6 + 3704)));
namespace\__storeI64($l6 + 232, (namespace\__loadI64($l6 + 3664)));
namespace\__storeI64($l6 + 240, (namespace\__loadI64($l6 + 3672)));
namespace\__storeI64($l6 + 248, (namespace\__loadI64($l6 + 3680)));
namespace\__storeI328($l6 + 325, $l19);
namespace\__storeI328($l6 + 324, $l7);
namespace\__storeI64($l6 + 272, (namespace\__loadI64($l6 + 3600)));
namespace\__storeI64($l6 + 264, (namespace\__loadI64($l6 + 3592)));
namespace\__storeI64($l6 + 256, (namespace\__loadI64($l6 + 3584)));
namespace\__storeI64($l6 + 280, (namespace\__loadI64($l6 + 3560)));
namespace\__storeI64($l6 + 288, (namespace\__loadI64($l6 + 3568)));
namespace\__storeI64($l6 + 296, (namespace\__loadI64($l6 + 3576)));
$t67 = F68::run(($l0 + 3440) & 0xFFFFFFFF, 224, 2081889827);
namespace\__copy($__bloodpdfEngineM, $t67, ($l6 + 104) & 0xFFFFFFFF, 224);
namespace\__copy($__bloodpdfEngineM, ($l6 + 432) & 0xFFFFFFFF, ($l6 + 10024) & 0xFFFFFFFF, 3128);
F136::run(($l6 + 432) & 0xFFFFFFFF);
namespace\f860(($l6 + 10024) & 0xFFFFFFFF);
namespace\__storeI328($l6 + 3519, 0);
namespace\__storeI328($l6 + 3547, 0);
if ((((namespace\__loadI328U($l6 + 3467)) !== 2))) { goto B249; }
namespace\__storeI328($l6 + 3467, 0);
B249:
$l10 = (F140::run($l0, ($l6 + 432) & 0xFFFFFFFF));
$l12 = (namespace\__loadI64($l0 + 1424));
$l20 = $l2;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B257; }
$l9 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B265; }
namespace\__store24($l6 + 13152, 0, $l12, $l9);
F586::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$l9 = (namespace\__loadI32($l6 + 13152));
$l12 = (namespace\__loadI64($l6 + 13160));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l6 + 13168)), $l12, $l9);
B265:
namespace\__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l9 = 4294967295;
$l13 = (namespace\__loadI64($l0 + 1624));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B286; }
$l9 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B286:
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
$l7 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 4294967295))) { goto B309; }
$l12 = $l9;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B305; }
$t85 = namespace\__loadI32($l0 + 1616);
$l14 = (($l9 * 28) & 0xFFFFFFFF);
$t87 = ((namespace\__loadI328U((((($t85 + $l14) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t87 === 0) { goto B315; } elseif ($t87 === 1) { goto B316; } else { goto B299; }
B316:
F536::run(($l6 + 24) & 0xFFFFFFFF, $l4, $l9);
namespace\__storeI64($l6 + 13168, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 13160, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l6 + 13152, (namespace\__loadI64($l6 + 24)));
namespace\f65($l6, ($l6 + 13152) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l6 + 13224, $l13);
$l8 = (namespace\__loadI64($l6 + 8));
namespace\__storeI64($l6 + 13216, $l8);
namespace\__storeI64($l6 + 13208, (namespace\__loadI64($l6)));
if ((((namespace\__loadI64($l6 + 13168)) < 1))) { goto B339; }
namespace\f64(($l6 + 13152) & 0xFFFFFFFF);
B339:
$l8 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l8;
if ((($l13 < 1))) { goto B346; }
namespace\f64(($l6 + 13208) & 0xFFFFFFFF);
B346:
if ((($l8 === 0))) { goto B299; }
goto B307;
B315:
F869::run(($l6 + 48) & 0xFFFFFFFF, $l4, $l9);
$l13 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 13200, $l13);
namespace\__storeI64($l6 + 13192, (namespace\__loadI64($l6 + 56)));
namespace\__storeI64($l6 + 13184, (namespace\__loadI64($l6 + 48)));
$l10 = (F1353::run(($l6 + 13184) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B365; }
namespace\f64(($l6 + 13184) & 0xFFFFFFFF);
B365:
if (($l10 & 1)) { goto B299; }
$l10 = 0;
$t104 = namespace\__loadI64($l0 + 1424);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t104 ^ \PHP_INT_MIN)))) { goto B373; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B373:
$t108 = namespace\__loadI64($l0 + 264);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t108 ^ \PHP_INT_MIN)))) { goto B304; }
$l10 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF)));
$t112 = ($l10 + 4294967278) & 0xFFFFFFFF;
if ($t112 === 0) { goto B300; } elseif ($t112 === 1) { goto B307; } elseif ($t112 === 2) { goto B384; } else { goto B308; }
B384:
$l9 = 4294967295;
$l13 = (namespace\__loadI64($l0 + 1624));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 1; }
$l9 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + $l14) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
B309:
$l9 = (($l7 === 4294967295)) ? $l2 : $l7;
goto B306;
B308:
if ((($l10 < 2))) { goto B300; }
B307:
$l9 = $l2;
B306:
$l10 = (namespace\__loadI328U($l0 + 3676));
namespace\__storeI328($l0 + 3676, 1);
$l14 = (namespace\__loadI32($l0 + 3656));
namespace\__storeI32($l0 + 3656, $l11);
$l4 = (namespace\__loadI32($l0 + 3652));
namespace\__storeI32($l0 + 3652, $l16);
$l7 = (namespace\__loadI32($l0 + 3648));
namespace\__storeI32($l0 + 3648, $l2);
$l16 = (namespace\__loadI32($l0 + 3640));
namespace\__storeI32($l0 + 3640, $l9);
$l21 = 1.0;
$l22 = 1.0;
$t123 = namespace\__loadF64($l0 + 3040);
$t124 = namespace\__loadF64($l0 + 3544);
$l23 = $t123 - $t124;
if ((($l23 < (1.0)))) { goto B426; }
$l22 = 1.0;
if ((($l23 != $l23))) { goto B426; }
$l22 = $l23;
if ((($l23 != (1.0)))) { goto B426; }
$l22 = 1.0;
B426:
$l23 = (namespace\__loadF64($l0 + 3048));
if ((($l23 < (1.0)))) { goto B440; }
if ((($l23 != $l23))) { goto B440; }
$l21 = $l23;
if ((($l23 != (1.0)))) { goto B440; }
$l21 = 1.0;
B440:
F319::run(($l6 + 328) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, $l21, $l5, 0, 0.0);
$l22 = (namespace\__loadF64($l6 + 336));
$l23 = (namespace\__loadF64($l6 + 328));
if ((((\abs($l23)) > (0.001)))) { goto B456; }
if (((((int)(((\abs($l22)) > (0.001)))) === 0))) { goto B455; }
B456:
F113::run($l0, ($l6 + 328) & 0xFFFFFFFF, -$l23, -$l22);
B455:
if (((($l15 & 255) === 0))) { goto B466; }
$l15 = ($l0 + 2000) & 0xFFFFFFFF;
$t137 = namespace\__loadI32($l0 + 3080);
$l12 = (namespace\__loadI64($l0 + 3088));
$l22 = (F1941::run(($l6 + 328) & 0xFFFFFFFF, $l15, (($l12 === 0)) ? 1299072 : $t137, $l12, 0));
if (((((int)(($l22 > (0.0)))) === 0))) { goto B466; }
$t141 = namespace\__loadI64($l0 + 2136);
$l9 = (namespace\__loadI32($l6 + 416));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B303; }
$l9 = ((namespace\__loadI32($l0 + 2128)) + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t145 = namespace\__loadF64($l9 + 72);
$t146 = namespace\__loadF64($l9 + 40);
$l23 = (namespace\__loadF64($l9 + 56));
$l21 = (namespace\__loadF64($l9 + 88));
$l22 = $t145 + (($t146 + ($l22 + $l23)) + $l21);
$t149 = namespace\__loadF64($l6 + 344);
if (((((int)(($l22 < $t149))) === 0))) { goto B466; }
$l24 = (namespace\__loadF64($l6 + 328));
$t152 = namespace\__loadI32($l0 + 3080);
$l12 = (namespace\__loadI64($l0 + 3088));
$l25 = (F1942::run(($l6 + 328) & 0xFFFFFFFF, $l15, ($l0 + 1752) & 0xFFFFFFFF, (($l12 === 0)) ? 1299072 : $t152, $l12, 0));
if (((((int)(($l25 < (1000000000000000.0)))) === 0))) { goto B496; }
$l23 = $l23 + ($l21 + $l24);
if (((((int)(($l25 > ($l23 + (0.01))))) === 0))) { goto B496; }
F588::run($l0, ($l6 + 328) & 0xFFFFFFFF, $l23 - $l25);
B496:
namespace\__storeF64($l6 + 344, $l22);
B466:
$l12 = (namespace\__loadI64($l0 + 1424));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B302; }
$l9 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B517; }
namespace\__store24($l6 + 13152, 0, $l12, $l9);
F586::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$l9 = (namespace\__loadI32($l6 + 13152));
$l12 = (namespace\__loadI64($l6 + 13160));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l6 + 13168)), $l12, $l9);
B517:
namespace\__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
namespace\__storeI32($l0 + 3656, $l14);
namespace\__storeI32($l0 + 3652, $l4);
namespace\__storeI32($l0 + 3648, $l7);
namespace\__storeI32($l0 + 3640, $l16);
namespace\__storeI328($l0 + 3676, $l10);
$l12 = (namespace\__loadI64($l0 + 3448));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B301; }
$l9 = (namespace\__loadI32($l0 + 3440));
if ((((namespace\__loadI64($l0 + 3456)) !== 0))) { goto B548; }
namespace\__store24($l6 + 13152, 0, $l12, $l9);
F131::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$l9 = (namespace\__loadI32($l6 + 13152));
$l12 = (namespace\__loadI64($l6 + 13160));
namespace\__store24($l0 + 3440, (namespace\__loadI64($l6 + 13168)), $l12, $l9);
B548:
$l9 = ($l9 + ((($l18 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t173 = namespace\__loadI32((($l9 + 32) & 0xFFFFFFFF));
$t174 = namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF));
$t175 = namespace\__loadI64((($l9 + 48) & 0xFFFFFFFF));
namespace\f538($t173, $t174, $t175);
namespace\__copy($__bloodpdfEngineM, $l9, ($l6 + 328) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 13232) & 0xFFFFFFFF;
$s0 = $l11;
return $s0;
B305:
namespace\f48(496522081, 14);
namespace\__trap();
B304:
namespace\f48(496522081, 55);
namespace\__trap();
B303:
namespace\f48(1040944913, 254);
namespace\__trap();
B302:
namespace\f48(1040944913, 334);
namespace\__trap();
B301:
namespace\f48(1040944913, 361);
namespace\__trap();
B300:
$l7 = (($l7 === 4294967295)) ? $l9 : $l7;
B299:
$l9 = 4294967295;
$l13 = (namespace\__loadI64($l0 + 1624));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 1; }
$l9 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + $l14) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B257:
namespace\f48(1040944913, 134);
namespace\__trap();
B195:
namespace\f45(1040944913, 73);
namespace\__trap();
B131:
namespace\f48(1040944913, 44);
namespace\__trap();
B119:
namespace\f48(1040944913, 35);
namespace\__trap();
B106:
namespace\f48(1040944913, 6);
namespace\__trap();
B36:
namespace\f45(1557397861, 54);
namespace\__trap();
B35:
namespace\f45(1557397861, 29);
namespace\__trap();
}
}
