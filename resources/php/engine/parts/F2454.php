<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2454 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1472) & 0xFFFFFFFF;
$l9 = $l4 & 1;
$l10 = 0;
$l11 = $l3;
$l12 = $l2;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B26; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < namespace\__s32(4294967295)))) { goto B18; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $l14;
if ((!(($l15 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B25; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = ((namespace\__loadI328U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { goto B39; } elseif ($t7 === 1) { goto B40; } else { goto B17; }
B40:
F536::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l14);
$l15 = (namespace\__loadI64($l7 + 120));
namespace\__storeI64($l7 + 176, $l15);
namespace\__storeI64($l7 + 168, (namespace\__loadI64($l7 + 112)));
namespace\__storeI64($l7 + 160, (namespace\__loadI64($l7 + 104)));
$l14 = (F1489::run(($l7 + 160) & 0xFFFFFFFF));
if ((($l15 < 1))) { goto B57; }
namespace\f64(($l7 + 160) & 0xFFFFFFFF);
B57:
$l10 = ($l14 ^ 1) | $l10;
goto B17;
B39:
F869::run(($l7 + 80) & 0xFFFFFFFF, $l8, $l14);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l7 + 392, $l16);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 384, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 376, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l17 = (F1353::run(($l7 + 376) & 0xFFFFFFFF));
if ((($l16 < 1))) { goto B78; }
namespace\f64(($l7 + 376) & 0xFFFFFFFF);
B78:
if (($l17 & 1)) { goto B17; }
$l17 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l15 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B86; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B86:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l17 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B24; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l17 === 20))) { goto B17; }
if (($addr = $l14 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 6) === 2))) { goto B17; }
if ((($l17 !== 13))) { goto B18; }
if (((($l10 & 1) === 0))) { goto B114; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l13 === 0))) { goto B23; }
B114:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l13 === 0))) { goto B22; }
$l10 = 0;
goto B17;
B26:
if (((($l10 & 1) === 0))) { goto B127; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l13 === 0))) { goto B21; }
goto B20;
B127:
if (((((int)(($l13 === 0))) === 0))) { goto B20; }
$l12 = 0;
$l13 = 0;
$l11 = 0;
goto B19;
B25:
namespace\f48(1315547396, 24);
namespace\__trap();
B24:
namespace\f48(1315547396, 76);
namespace\__trap();
B23:
namespace\f45(1315547396, 115);
namespace\__trap();
B22:
namespace\f45(1315547396, 124);
namespace\__trap();
B21:
namespace\f45(1315547396, 134);
namespace\__trap();
B20:
F283::run(($l7 + 64) & 0xFFFFFFFF, 32, $l13, 2631094793);
$l12 = (namespace\__loadI32($l7 + 64));
$l11 = (namespace\__loadI64($l7 + 72));
B19:
namespace\__store24($l7 + 352, $l11, 0, $l12);
namespace\__storeI64($l7 + 328, 0);
namespace\__storeI64($l7 + 336, 0);
namespace\__storeI64($l7 + 344, 0);
namespace\__storeI64($l7 + 304, 0);
namespace\__storeI64($l7 + 312, 0);
namespace\__storeI64($l7 + 320, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B180; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > namespace\__s32(4294967294)))) { goto B183; }
namespace\f134(($l7 + 304) & 0xFFFFFFFF, $l12);
goto B175;
B183:
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l12;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B179; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t46 = ((namespace\__loadI328U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t46 === 0) { goto B197; } elseif ($t46 === 1) { goto B198; } else { goto B175; }
B198:
namespace\f134(($l7 + 304) & 0xFFFFFFFF, $l12);
goto B175;
B197:
F869::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l12);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l7 + 296, $l15);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 288, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 280, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l14 = (F1353::run(($l7 + 280) & 0xFFFFFFFF));
if ((($l15 < 1))) { goto B221; }
namespace\f64(($l7 + 280) & 0xFFFFFFFF);
B221:
if (($l14 & 1)) { goto B175; }
$l14 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l11 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B229; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B229:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l14 ^ \PHP_INT_MIN) < ($t57 ^ \PHP_INT_MIN)))) { goto B178; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l10 === 20))) { goto B175; }
if (($addr = $l14 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 6) === 2))) { goto B175; }
if ((($l10 !== 13))) { goto B177; }
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l11 === 0))) { goto B257; }
$l10 = (namespace\__loadI32($l7 + 304));
F2026::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l10, $l11);
$l15 = (namespace\__loadI64($l7 + 32));
$l16 = (namespace\__loadI64($l7 + 24));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B266; }
if (((($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B176; }
$l11 = (namespace\__loadI64($l7 + 360));
F2022::run(($l7 + 256) & 0xFFFFFFFF, $l1, ($l10 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l15 - $l16) ? $v64 : namespace\__sub64($l15, $l16)), $l11, ((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11))) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
if ((((namespace\__loadI64($l7 + 264)) === 0))) { goto B278; }
namespace\__storeI32($l7 + 152, 4294967295);
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l7 + 264)));
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l7 + 272)));
namespace\__storeI328($l7 + 156, $l9);
F1818::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
goto B266;
B278:
if ((((namespace\__loadI64($l7 + 272)) === 0))) { goto B266; }
namespace\f85((namespace\__loadI6432U($l7 + 256)));
B266:
namespace\__storeI64($l7 + 312, 0);
B257:
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
F2453::run(($l7 + 232) & 0xFFFFFFFF, $l1, $l12);
if (($addr = $l7 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
F2022::run(($l7 + 208) & 0xFFFFFFFF, $l1, (($l15 === 0)) ? 1299072 : $l10, $l15, $l11, ((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11))) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B312; }
namespace\f85($l10);
B312:
$l10 = 1;
if (($l4 & 1)) { goto B320; }
if (($addr = $l14 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (int)(((\ord($__bloodpdfEngineM[$addr])) === 2));
B320:
namespace\__storeI32($l7 + 152, $l12);
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 128, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 136, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 144, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI328($l7 + 156, $l10);
F1818::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
goto B175;
B180:
$l3 = (namespace\__loadI64($l7 + 312));
if ((($l3 === 0))) { goto B344; }
$l2 = (namespace\__loadI32($l7 + 304));
F2026::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$l11 = (namespace\__loadI64($l7 + 16));
$l15 = (namespace\__loadI64($l7 + 8));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B343; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B342; }
namespace\f48(1315547396, 370);
namespace\__trap();
B344:
if ((((namespace\__loadI64($l7 + 320)) === 0))) { goto B363; }
namespace\f85((namespace\__loadI6432U($l7 + 304)));
B363:
if ((((namespace\__loadI64($l7 + 344)) === 0))) { goto B341; }
namespace\f85((namespace\__loadI6432U($l7 + 328)));
goto B341;
B343:
if ((((namespace\__loadI64($l7 + 320)) === 0))) { goto B377; }
namespace\f85($l2);
B377:
if ((((namespace\__loadI64($l7 + 344)) === 0))) { goto B341; }
namespace\f85((namespace\__loadI6432U($l7 + 328)));
goto B341;
B342:
$l3 = (namespace\__loadI64($l7 + 360));
F2022::run(($l7 + 184) & 0xFFFFFFFF, $l1, ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l15) ? $v64 : namespace\__sub64($l11, $l15)), $l3, ((($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 - $l3) ? $v64 : namespace\__sub64($l13, $l3))) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
if ((((namespace\__loadI64($l7 + 320)) === 0))) { goto B393; }
namespace\f85($l2);
B393:
if ((((namespace\__loadI64($l7 + 344)) === 0))) { goto B399; }
namespace\f85((namespace\__loadI6432U($l7 + 328)));
B399:
if ((((namespace\__loadI64($l7 + 192)) === 0))) { goto B406; }
namespace\__storeI32($l7 + 152, 4294967295);
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 184)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l7 + 192)));
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l7 + 200)));
namespace\__storeI328($l7 + 156, $l9);
F1818::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
goto B341;
B406:
if ((((namespace\__loadI64($l7 + 200)) === 0))) { goto B341; }
namespace\f85((namespace\__loadI6432U($l7 + 184)));
B341:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 368)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 360)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 352)));
$__bloodpdfEngineG0 = ($l7 + 400) & 0xFFFFFFFF;
return;
B179:
namespace\f48(1315547396, 165);
namespace\__trap();
B178:
namespace\f48(1315547396, 214);
namespace\__trap();
B177:
namespace\f134(($l7 + 304) & 0xFFFFFFFF, $l12);
goto B175;
B176:
namespace\f48(1315547396, 274);
namespace\__trap();
B175:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
B18:
$l10 = 1;
B17:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
}
}
