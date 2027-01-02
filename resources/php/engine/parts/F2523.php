<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2523 {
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
if (($addr = $l12 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B48; }
$l13 = (namespace\__loadF64($l12 + 144));
$l14 = (namespace\__loadF64($l12 + 136));
$t13 = namespace\__loadF64($l12 + 128);
$l15 = $l2 + $t13;
$t14 = namespace\__loadF64($l12 + 120);
$l16 = $l1 + $t14;
if (((((int)(((namespace\__loadI64($l4 + 16)) === 0))) === 0))) { goto B66; }
namespace\__store24($l6 + 168, 0, $l8, $l10);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l8 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l8, $l10);
B66:
$l12 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l12 + 144, $l13);
namespace\__storeF64($l12 + 136, $l14);
namespace\__storeF64($l12 + 128, $l15);
namespace\__storeF64($l12 + 120, $l16);
namespace\__storeI328($l12 + 112, 1);
B48:
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
if (($addr = $l12 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B92; }
$l13 = (namespace\__loadF64($l12 + 184));
$l14 = (namespace\__loadF64($l12 + 176));
$t24 = namespace\__loadF64($l12 + 168);
$l15 = $l2 + $t24;
$t25 = namespace\__loadF64($l12 + 160);
$l16 = $l1 + $t25;
if (((((int)(((namespace\__loadI64($l4 + 16)) === 0))) === 0))) { goto B106; }
namespace\__store24($l6 + 168, 0, $l8, $l10);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l8 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l8, $l10);
B106:
$l10 = ($l10 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l10 + 184, $l13);
namespace\__storeF64($l10 + 176, $l14);
namespace\__storeF64($l10 + 168, $l15);
namespace\__storeF64($l10 + 160, $l16);
namespace\__storeI328($l10 + 152, 1);
B92:
if ((($l1 != (0.0)))) { goto B133; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
goto B132;
B133:
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((((namespace\__loadI328U((($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0))) { goto B132; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B152; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B156; }
$l11 = 0;
$l18 = 0;
goto B155;
B156:
namespace\__store24($l6 + 168, 0, $l17, $l12);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l12 = (namespace\__loadI32($l6 + 168));
$l17 = (namespace\__loadI64($l6 + 176));
$l8 = (namespace\__loadI64($l6 + 184));
namespace\__store24($l4, $l8, $l17, $l12);
$l11 = (int)(((namespace\__loadI328U((($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0));
$l18 = (int)(($l8 === 0));
B155:
$l10 = ($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l10, 0);
if (($l11)) { goto B132; }
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__copy($__bloodpdfEngineM, ($l6 + 88) & 0xFFFFFFFF, ($l10 + 32) & 0xFFFFFFFF, 80);
if ((($l8 === 0))) { goto B151; }
if ((($l19 === 0))) { goto B204; }
$l21 = $l8;
goto B203;
B204:
namespace\__storeI64($l6 + 184, 0);
namespace\__storeI64($l6 + 176, $l8);
$l20 = 0;
namespace\__storeI32($l6 + 172, 0);
namespace\__storeI32($l6 + 168, $l11);
F789::run(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l19 = (namespace\__loadI64($l6 + 184));
$l21 = (namespace\__loadI64($l6 + 176));
$l11 = (namespace\__loadI32($l6 + 168));
B203:
$l10 = $l11;
goto B150;
B152:
namespace\f48(75542730, 119);
namespace\__trap();
B151:
$l10 = 1299584;
$l21 = 0;
B150:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B232; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
namespace\__storeF64($l10, $l1 + $t55);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B232:
namespace\__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF, 80);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B24; }
if ((($l18 === 0))) { goto B248; }
namespace\__store24($l6 + 168, 0, $l17, $l12);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l12 = (namespace\__loadI32($l6 + 168));
$l17 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l17, $l12);
B248:
$l10 = ($l12 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B266; }
F791::run($l10);
B266:
namespace\__storeI64($l10 + 24, $l19);
namespace\__storeI64($l10 + 16, $l21);
namespace\__storeI32($l10 + 12, $l20);
namespace\__storeI32($l10 + 8, $l11);
namespace\__storeI328($l10, 1);
namespace\__copy($__bloodpdfEngineM, ($l10 + 32) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 80);
B132:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B23; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l10 = (($l7 * 696) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64((($l18 + $l10) & 0xFFFFFFFF) + 512));
$l20 = 0;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B291; }
$l9 = $l8;
goto B290;
B291:
namespace\__store24($l6 + 168, 0, $l17, $l18);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l18 = (namespace\__loadI32($l6 + 168));
$l17 = (namespace\__loadI64($l6 + 176));
$l19 = (namespace\__loadI64($l6 + 184));
namespace\__store24($l4, $l19, $l17, $l18);
$l9 = (namespace\__loadI64((($l18 + $l10) & 0xFFFFFFFF) + 512));
$l20 = (int)(($l19 === 0));
B290:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B22; }
$l11 = ($l18 + $l10) & 0xFFFFFFFF;
if (((((int)(($l9 === 0))) === 0))) { goto B322; }
$l10 = 1299584;
goto B321;
B322:
$l10 = (namespace\__loadI32($l11 + 504));
if ((((namespace\__loadI64($l11 + 520)) !== 0))) { goto B321; }
namespace\__store24($l6 + 168, 0, $l9, $l10);
F793::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l11 + 504, (namespace\__loadI64($l6 + 184)), $l9, $l10);
B321:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B348; }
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
B348:
if (($addr = $l11 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($l20)) { goto B373; }
$l9 = $l8;
goto B372;
B373:
namespace\__store24($l6 + 168, 0, $l17, $l18);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l17, $l17, 151085461);
$l18 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l9, $l18);
$l9 = (namespace\__loadI64((($l18 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 464));
B372:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
if (((((int)(($l9 === 0))) === 0))) { goto B399; }
$l10 = 1299584;
goto B398;
B399:
$l12 = ($l18 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l12 + 456));
if ((((namespace\__loadI64($l12 + 472)) !== 0))) { goto B398; }
namespace\__store24($l6 + 168, 0, $l9, $l10);
F789::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l12 + 456, (namespace\__loadI64($l6 + 184)), $l9, $l10);
B398:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B426; }
$t100 = namespace\__loadF64($l10);
namespace\__storeF64($l10, $l1 + $t100);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B426:
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l12 = (($l7 * 696) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64((($l10 + $l12) & 0xFFFFFFFF) + 488));
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B445; }
$l9 = $l8;
goto B444;
B445:
$l9 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l6 + 168, 0, $l9, $l10);
namespace\f144(($l6 + 168) & 0xFFFFFFFF, $l9, $l9, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l4, (namespace\__loadI64($l6 + 184)), $l9, $l10);
$l9 = (namespace\__loadI64((($l10 + $l12) & 0xFFFFFFFF) + 488));
B444:
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B20; }
if (((((int)(($l9 === 0))) === 0))) { goto B475; }
$l10 = 1299584;
goto B474;
B475:
$l12 = ($l10 + $l12) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l12 + 480));
if ((((namespace\__loadI64($l12 + 496)) !== 0))) { goto B474; }
namespace\__store24($l6 + 168, 0, $l9, $l10);
F2524::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l9);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l12 + 480, (namespace\__loadI64($l6 + 184)), $l9, $l10);
B474:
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
$l8 = (namespace\__loadI6416U($l0 + 104));
$l9 = (namespace\__loadI6432U($l0 + 100));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B523; }
F694::run($l3, $l9, $l1, $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B523:
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l8 === 0))) === 0))) { goto B535; }
$l10 = 1299584;
goto B534;
B535:
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B534; }
namespace\__store24($l6 + 168, 0, $l8, $l10);
namespace\f528(($l6 + 168) & 0xFFFFFFFF, $l8, $l8, 151085461);
$l10 = (namespace\__loadI32($l6 + 168));
$l9 = (namespace\__loadI64($l6 + 176));
namespace\__store24($l0 + 32, (namespace\__loadI64($l6 + 184)), $l9, $l10);
B534:
$l12 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B25; }
F2523::run($l10, $l1, $l2, $l3, $l4, $l12);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = ($l10 + 112) & 0xFFFFFFFF;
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
