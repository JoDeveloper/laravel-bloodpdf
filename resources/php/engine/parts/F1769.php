<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1769 {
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
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l6 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((((int)(($l1 == (0.0)))) & ((int)(($l2 == (0.0)))))) { goto B25; }
if ((($l5 >= 256))) { goto B25; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
namespace\__storeF64($l0 + 8, $l2 + $t2);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
namespace\__storeF64($l0, $l1 + $t3);
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 === 4294967295))) { goto B36; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l9 = $l7;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B36; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l11 = (($l7 * 696) & 0xFFFFFFFF);
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l12 + 112) & 0xFFFFFFFF))) !== 1))) { goto B48; }
$l13 = (namespace\__loadF64((($l12 + 144) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l12 + 136) & 0xFFFFFFFF)));
$t13 = namespace\__loadF64((($l12 + 128) & 0xFFFFFFFF));
$l15 = $l2 + $t13;
$t14 = namespace\__loadF64((($l12 + 120) & 0xFFFFFFFF));
$l16 = $l1 + $t14;
if (((((int)(((namespace\__loadI64($l4 + 16)) === 0))) === 0))) { goto B65; }
namespace\__store24($l6 + 168, 0, $l8, $l10);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l8 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l8, $l10);
B65:
$l12 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l12 + 144) & 0xFFFFFFFF), $l13);
namespace\__storeF64((($l12 + 136) & 0xFFFFFFFF), $l14);
namespace\__storeF64((($l12 + 128) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l12 + 120) & 0xFFFFFFFF), $l16);
namespace\__storeI328((($l12 + 112) & 0xFFFFFFFF), 1);
B48:
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l12 + 152) & 0xFFFFFFFF))) !== 1))) { goto B91; }
$l13 = (namespace\__loadF64((($l12 + 184) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l12 + 176) & 0xFFFFFFFF)));
$t24 = namespace\__loadF64((($l12 + 168) & 0xFFFFFFFF));
$l15 = $l2 + $t24;
$t25 = namespace\__loadF64((($l12 + 160) & 0xFFFFFFFF));
$l16 = $l1 + $t25;
if (((((int)(((namespace\__loadI64($l4 + 16)) === 0))) === 0))) { goto B104; }
namespace\__store24($l6 + 168, 0, $l8, $l10);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l8 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l8, $l10);
B104:
$l10 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l10 + 184) & 0xFFFFFFFF), $l13);
namespace\__storeF64((($l10 + 176) & 0xFFFFFFFF), $l14);
namespace\__storeF64((($l10 + 168) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l10 + 160) & 0xFFFFFFFF), $l16);
namespace\__storeI328((($l10 + 152) & 0xFFFFFFFF), 1);
B91:
if ((($l1 != (0.0)))) { goto B131; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
goto B130;
B131:
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((((namespace\__loadI328U((($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0))) { goto B130; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B150; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B154; }
$l11 = 0;
$l18 = 0;
goto B153;
B154:
namespace\__store24($l6 + 168, 0, $l17, $l12);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l12 = (namespace\__loadI32($l6 + 168));
$l17 = (namespace\__loadI64($l6 + 176));
$l8 = (namespace\__loadI64($l6 + 184));
namespace\__store24($l4, $l8, $l17, $l12);
$l11 = (int)(((namespace\__loadI328U((($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0));
$l18 = (int)(($l8 === 0));
B153:
$l10 = ($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l10, 0);
if (($l11)) { goto B130; }
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__copy($__bloodpdfEngineM, ($l6 + 88) & 0xFFFFFFFF, ($l10 + 32) & 0xFFFFFFFF, 80);
if ((($l8 === 0))) { goto B149; }
if ((($l19 === 0))) { goto B202; }
$l21 = $l8;
goto B201;
B202:
namespace\__storeI64($l6 + 184, 0);
namespace\__storeI64($l6 + 176, $l8);
$l20 = 0;
namespace\__storeI32($l6 + 172, 0);
namespace\__storeI32($l6 + 168, $l11);
F775::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l19 = (namespace\__loadI64($l6 + 184));
$l21 = (namespace\__loadI64($l6 + 176));
$l11 = (namespace\__loadI32($l6 + 168));
B201:
$l10 = $l11;
goto B148;
B150:
namespace\f48(75542730, 119);
namespace\__trap();
B149:
$l10 = 1298688;
$l21 = 0;
B148:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B230; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
namespace\__storeF64($l10, $l1 + $t55);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B230:
namespace\__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF, 80);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B24; }
if ((($l18 === 0))) { goto B246; }
namespace\__store24($l6 + 168, 0, $l17, $l12);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l12 = (namespace\__loadI32($l6 + 168));
$l17 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l17, $l12);
B246:
$l10 = ($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B264; }
F766::run($l10);
B264:
namespace\__storeI64($l10 + 24, $l19);
namespace\__storeI64($l10 + 16, $l21);
namespace\__storeI32($l10 + 12, $l20);
namespace\__storeI32($l10 + 8, $l11);
namespace\__storeI328($l10, 1);
namespace\__copy($__bloodpdfEngineM, ($l10 + 32) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 80);
B130:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B23; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l10 = (($l7 * 696) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64((((($l18 + $l10) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF)));
$l20 = 0;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B289; }
$l9 = $l8;
goto B288;
B289:
namespace\__store24($l6 + 168, 0, $l17, $l18);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l18 = (namespace\__loadI32($l6 + 168));
$l17 = (namespace\__loadI64($l6 + 176));
$l19 = (namespace\__loadI64($l6 + 184));
namespace\__store24($l4, $l19, $l17, $l18);
$l9 = (namespace\__loadI64((((($l18 + $l10) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF)));
$l20 = (int)(($l19 === 0));
B288:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B22; }
$l11 = ($l18 + $l10) & 0xFFFFFFFF;
if (((((int)(($l9 === 0))) === 0))) { goto B320; }
$l10 = 1298688;
goto B319;
B320:
$l10 = (namespace\__loadI32((($l11 + 504) & 0xFFFFFFFF)));
if ((((namespace\__loadI64((($l11 + 520) & 0xFFFFFFFF))) !== 0))) { goto B319; }
namespace\__store24($l6 + 168, 0, $l9, $l10);
F778::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
$t79 = namespace\__loadI64($l6 + 184);
namespace\__storeI64((($l11 + 520) & 0xFFFFFFFF), $t79);
namespace\__storeI64((($l11 + 512) & 0xFFFFFFFF), $l9);
namespace\__storeI32((($l11 + 508) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l11 + 504) & 0xFFFFFFFF), $l10);
B319:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B346; }
$t81 = namespace\__loadF64($l10);
namespace\__storeF64($l10, $l1 + $t81);
$l12 = ($l10 + 8) & 0xFFFFFFFF;
$t82 = namespace\__loadF64($l12);
namespace\__storeF64($l12, $l2 + $t82);
$l12 = ($l10 + 32) & 0xFFFFFFFF;
$t83 = namespace\__loadF64($l12);
namespace\__storeF64($l12, $l1 + $t83);
$l12 = ($l10 + 40) & 0xFFFFFFFF;
$t84 = namespace\__loadF64($l12);
namespace\__storeF64($l12, $l2 + $t84);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 80) & 0xFFFFFFFF;
continue 1;
}
B346:
$l8 = (namespace\__loadI64((($l11 + 464) & 0xFFFFFFFF)));
if (($l20)) { goto B370; }
$l9 = $l8;
goto B369;
B370:
namespace\__store24($l6 + 168, 0, $l17, $l18);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l18 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l9, $l18);
$l9 = (namespace\__loadI64((((($l18 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF)));
B369:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
if (((((int)(($l9 === 0))) === 0))) { goto B396; }
$l10 = 1298688;
goto B395;
B396:
$l12 = ($l18 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l12 + 456) & 0xFFFFFFFF)));
if ((((namespace\__loadI64((($l12 + 472) & 0xFFFFFFFF))) !== 0))) { goto B395; }
namespace\__store24($l6 + 168, 0, $l9, $l10);
F775::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
$t98 = namespace\__loadI64($l6 + 184);
namespace\__storeI64((($l12 + 472) & 0xFFFFFFFF), $t98);
namespace\__storeI64((($l12 + 464) & 0xFFFFFFFF), $l9);
namespace\__storeI32((($l12 + 460) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l12 + 456) & 0xFFFFFFFF), $l10);
B395:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B423; }
$t100 = namespace\__loadF64($l10);
namespace\__storeF64($l10, $l1 + $t100);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B423:
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l12 = (($l7 * 696) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64((((($l10 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF)));
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B442; }
$l9 = $l8;
goto B441;
B442:
$l9 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l6 + 168, 0, $l9, $l10);
namespace\f148(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l9, $l10);
$l9 = (namespace\__loadI64((((($l10 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF)));
B441:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B20; }
if (((((int)(($l9 === 0))) === 0))) { goto B472; }
$l10 = 1298688;
goto B471;
B472:
$l12 = ($l10 + $l12) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l12 + 480) & 0xFFFFFFFF)));
if ((((namespace\__loadI64((($l12 + 496) & 0xFFFFFFFF))) !== 0))) { goto B471; }
namespace\__store24($l6 + 168, 0, $l9, $l10);
F1770::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
$t117 = namespace\__loadI64($l6 + 184);
namespace\__storeI64((($l12 + 496) & 0xFFFFFFFF), $t117);
namespace\__storeI64((($l12 + 488) & 0xFFFFFFFF), $l9);
namespace\__storeI32((($l12 + 484) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l12 + 480) & 0xFFFFFFFF), $l10);
B471:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B36; }
$t119 = namespace\__loadF64($l10);
namespace\__storeF64($l10, $l1 + $t119);
$l12 = ($l10 + 16) & 0xFFFFFFFF;
$t120 = namespace\__loadF64($l12);
namespace\__storeF64($l12, $l2 + $t120);
$l12 = ($l10 + 8) & 0xFFFFFFFF;
$t121 = namespace\__loadF64($l12);
namespace\__storeF64($l12, $l2 + $t121);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
B36:
$l8 = (namespace\__loadI6416U($l0 + 100));
$l9 = (namespace\__loadI6432U($l0 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B520; }
F627::run($l3, $l9, $l1, $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B520:
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l8 === 0))) === 0))) { goto B532; }
$l10 = 1298688;
goto B531;
B532:
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B531; }
namespace\__store24($l6 + 168, 0, $l8, $l10);
namespace\f474(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l0 + 32, (namespace\__loadI64($l6 + 184)), $l9, $l10);
B531:
$l12 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B25; }
F1769::run($l10, $l1, $l2, $l3, $l4, $l12);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
B25:
$__bloodpdfEngineG0 = ($l6 + 192) & 0xFFFFFFFF;
return;
B24:
namespace\f48(75542730, 129);
namespace\__trap();
B23:
namespace\f48(75542730, 142);
namespace\__trap();
B22:
namespace\f48(75542730, 139);
namespace\__trap();
B21:
namespace\f48(75542730, 185);
namespace\__trap();
B20:
namespace\f48(75542730, 195);
namespace\__trap();
}
}
