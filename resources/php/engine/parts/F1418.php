<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1418 {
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
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
namespace\__store24($l0 + 8, 0, 21, 1055690);
namespace\__storeI328($l0, 1);
goto B25;
B26:
$l5 = (namespace\__loadI328U($l1));
if (((($l5 & 15) === 8))) { goto B36; }
namespace\__store24($l0 + 8, 0, 35, 1059806);
namespace\__storeI328($l0, 1);
goto B25;
B36:
$t3 = namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t4 = ($l5 << (8 & 31)) & 0xFFFFFFFF;
$l5 = $t3;
if ((((namespace\__remu(($t4 | $l5), 31)) === 0))) { goto B48; }
namespace\__store24($l0 + 8, 0, 28, 1055356);
namespace\__storeI328($l0, 1);
goto B25;
B48:
if (((($l5 & 32) === 0))) { goto B61; }
namespace\__store24($l0 + 8, 0, 42, 1090222);
namespace\__storeI328($l0, 1);
goto B25;
B61:
namespace\__storeI64($l4 + 160, 0);
namespace\__storeI64($l4 + 176, 0);
namespace\__storeI64($l4 + 184, 0);
$l6 = (\is_int($v64 = $l2 + -6) ? $v64 : namespace\__add64($l2, -6));
namespace\__storeI64($l4 + 168, $l6);
$l7 = namespace\__add64(($l6 << (1 & 63)), 64);
$l8 = ((($l3 ^ \PHP_INT_MIN) < (134217728 ^ \PHP_INT_MIN))) ? $l3 : 134217728;
namespace\f93(($l4 + 136) & 0xFFFFFFFF, ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l7 : $l8);
$l9 = ($l1 + 6) & 0xFFFFFFFF;
$l10 = ($l1 + 2) & 0xFFFFFFFF;
$l11 = ($l4 + 8) & 0xFFFFFFFF;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l12)) { goto B90; }
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 1);
if (((namespace\__loadI328U($l4)))) { goto B89; }
$l12 = (namespace\__loadI32($l4 + 8));
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 2);
if (((namespace\__loadI328U($l4)))) { goto B100; }
$l5 = (namespace\__loadI32($l4 + 8));
if (($l5)) { goto B112; }
$l3 = (namespace\__loadI64($l4 + 160));
$l5 = ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadI32($l4 + 180);
$l13 = (0 - ($t16 & 4294967288)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B122; }
$l7 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B104; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l3 = $l7;
continue 1;
}
B122:
namespace\__storeI64($l4 + 176, 0);
$l14 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B105; }
$l15 = (namespace\__loadI64($l4 + 168));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B140; }
$l3 = 0;
$l13 = 1056352;
$l5 = 0;
$l7 = 30;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B140:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B106; }
$l7 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B107; }
$l16 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B108; }
$l17 = (\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B109; }
$t28 = namespace\__loadI648U((($l10 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t29 = namespace\__loadI648U((($l10 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = (namespace\__loadI648U((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF))) << (8 & 63);
$l17 = (namespace\__loadI648U((($l10 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l7 = $l16 | $l17;
if (((((($t28 << (8 & 63)) | $t29) ^ $l7) === 65535))) { goto B165; }
$l3 = 0;
$l13 = 1056636;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B165:
$l18 = (\is_int($v64 = $l7 + $l14) ? $v64 : namespace\__add64($l7, $l14));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B184; }
$l3 = 0;
$l13 = 1050572;
$l5 = 0;
$l7 = 34;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B184:
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B110; }
$t39 = namespace\__loadI64($l4 + 144);
if ((namespace\__ltu64(((\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7))), $t39))) { goto B110; }
$l14 = (\is_int($v64 = $l16 + $l17) ? $v64 : namespace\__add64($l16, $l17));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l7))) { goto B204; }
if ((!namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l3 + $l7) ? $v64 : namespace\__add64($l3, $l7))), 4)), $l6))) { goto B111; }
$l13 = (namespace\__loadI328U($l5));
namespace\__storeI328((namespace\f69(($l4 + 136) & 0xFFFFFFFF, 1, 467938595)), $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B204:
namespace\__storeI64($l4 + 160, $l18);
continue 1;
B112:
if ((($l5 === 1))) { goto B223; }
if ((($l5 !== 2))) { goto B226; }
$l19 = 1;
$l3 = 0;
$l13 = 0;
$l20 = 0;
$l7 = 0;
goto B88;
B226:
$l3 = 0;
$l13 = 1088918;
$l5 = 0;
$l7 = 28;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B223:
$l14 = (F265::run(288, 1, 467938595));
$l19 = ($l14 & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l19, 8, 288);
$l13 = ($l19 + 144) & 0xFFFFFFFF;
$l3 = 112;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B254; }
$l13 = ($l19 + 256) & 0xFFFFFFFF;
$l3 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B259; }
namespace\__storeI328($l13, 7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
B259:
F929::run($l4, $l19, 288, 288);
$l13 = (namespace\__loadI32($l4 + 8));
if (((namespace\__loadI328U($l4)))) { goto B251; }
$l21 = (namespace\__loadI32($l4 + 36));
$l19 = (namespace\__loadI32($l4 + 32));
$l7 = (namespace\__loadI64($l4 + 24));
$l3 = (namespace\__loadI64($l4 + 16));
$l20 = (namespace\__loadI32($l4 + 12));
namespace\f80($l14 & 4294967295);
goto B88;
B254:
namespace\__storeI328($l13, 9);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
B251:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
namespace\f80($l14 & 4294967295);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B111:
namespace\f48(233969297, 215);
namespace\__trap();
B110:
$l3 = 0;
$l13 = 1057602;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B109:
namespace\f48(233969297, 156);
namespace\__trap();
B108:
namespace\f48(233969297, 148);
namespace\__trap();
B107:
namespace\f48(233969297, 138);
namespace\__trap();
B106:
namespace\f48(233969297, 132);
namespace\__trap();
B105:
namespace\f45(233969297, 119);
namespace\__trap();
B104:
namespace\f45(233969297, 95);
namespace\__trap();
B100:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B90:
$l7 = (namespace\__loadI64($l4 + 152));
$l10 = (namespace\__loadI32($l4 + 140));
$l5 = (namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI32($l4 + 136));
$l3 = (namespace\__loadI64($l4 + 144));
if ((((F894::run((($l3 === 0)) ? 1299584 : $l13, $l3)) === ((namespace\__rotl32(($l5 & 16711935), 32 - (8 & 31))) | ((namespace\__rotl32($l5, 32 - (24 & 31))) & 16711935))))) { goto B356; }
if ((($l7 === 0))) { goto B364; }
namespace\f80($l13);
B364:
namespace\__store24($l0 + 8, 0, 31, 1057016);
namespace\__storeI328($l0, 1);
goto B25;
B356:
namespace\__storeI64($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI32($l0 + 12, $l10);
namespace\__storeI32($l0 + 8, $l13);
namespace\__storeI328($l0, 0);
goto B25;
B89:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
if ((((namespace\__loadI64($l4 + 152)) === 0))) { goto B86; }
goto B87;
B88:
namespace\__storeI32($l4 + 132, $l21);
namespace\__storeI32($l4 + 128, $l19);
namespace\__storeI64($l4 + 120, $l7);
namespace\__storeI64($l4 + 112, $l3);
namespace\__storeI32($l4 + 108, $l20);
namespace\__storeI32($l4 + 104, $l13);
$l19 = 1;
if ((($l5 === 1))) { goto B406; }
$l3 = 0;
$l13 = 0;
$l20 = 0;
$l7 = 0;
goto B405;
B406:
$l14 = (F265::run(32, 1, 467938595));
$l13 = ($l14 & 0xFFFFFFFF);
namespace\__storeI64($l13 + 24, 361700864190383365);
namespace\__storeI64($l13 + 16, 361700864190383365);
namespace\__storeI64($l13 + 8, 361700864190383365);
namespace\__storeI64($l13, 361700864190383365);
F929::run($l4, $l13, 32, 32);
$l13 = (namespace\__loadI32($l4 + 8));
if (((namespace\__loadI328U($l4)))) { goto B404; }
$l22 = (namespace\__loadI32($l4 + 36));
$l19 = (namespace\__loadI32($l4 + 32));
$l7 = (namespace\__loadI64($l4 + 24));
$l3 = (namespace\__loadI64($l4 + 16));
$l20 = (namespace\__loadI32($l4 + 12));
namespace\f80($l14 & 4294967295);
B405:
namespace\__storeI32($l4 + 100, $l22);
namespace\__storeI32($l4 + 96, $l19);
namespace\__storeI64($l4 + 88, $l7);
namespace\__storeI64($l4 + 80, $l3);
namespace\__storeI32($l4 + 76, $l20);
namespace\__storeI32($l4 + 72, $l13);
if ((($l5 !== 2))) { goto B403; }
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 5);
if (((namespace\__loadI328U($l4)))) { goto B450; }
$l5 = (namespace\__loadI32($l4 + 8));
$l20 = ($l5 + 257) & 0xFFFFFFFF;
if ((($l20 < $l5))) { goto B449; }
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 5);
if (((namespace\__loadI328U($l4)))) { goto B461; }
$l5 = ((namespace\__loadI32($l4 + 8)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B460; }
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 4);
if (((namespace\__loadI328U($l4)))) { goto B471; }
$l19 = (namespace\__loadI32($l4 + 8));
$l13 = ($l19 + 4) & 0xFFFFFFFF;
if ((($l13 < $l19))) { goto B470; }
$l17 = $l20;
$l16 = $l5;
$l14 = (namespace\f266(19, 1, 467938595));
$l19 = ($l14 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l5))) { goto B486; }
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 3);
if (((namespace\__loadI328U($l4)))) { goto B492; }
$t114 = namespace\__loadI328U(((((($l5 < 18)) ? $l5 : 18) + 1244712) & 0xFFFFFFFF));
$t115 = namespace\__loadI32($l4 + 8);
namespace\__storeI328((($l19 + $t114) & 0xFFFFFFFF), $t115);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B492:
break;
}
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f80($l14 & 4294967295);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B486:
F929::run($l4, $l19, 19, 19);
$l14 = $l14 & 4294967295;
if (((namespace\__loadI328U($l4)))) { goto B522; }
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l11 + 24)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l11)));
namespace\f80($l14);
$l15 = (\is_int($v64 = $l16 + $l17) ? $v64 : namespace\__add64($l16, $l17));
$l23 = (int)(($l15 === 0));
if ((($l23 === 0))) { goto B536; }
$l19 = 0;
$l24 = 1299584;
goto B535;
B536:
$l24 = ((namespace\f266($l15, 1, 467938595)) & 0xFFFFFFFF);
$l19 = $l24;
B535:
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B560; }
F1967::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, ($l4 + 40) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4)))) { goto B559; }
$l5 = (namespace\__loadI32($l4 + 8));
if ((($l5 >= 16))) { goto B567; }
namespace\__storeI328((($l19 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B567:
$t135 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ($t135 === 0) { goto B579; } elseif ($t135 === 1) { goto B578; } elseif ($t135 === 2) { goto B576; } else { goto B577; }
B579:
if ((($l14 !== 0))) { goto B583; }
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1052488;
$l5 = 0;
$l7 = 34;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B583:
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 2);
if (((namespace\__loadI328U($l4)))) { goto B557; }
$l5 = (namespace\__loadI32($l4 + 8));
$l13 = ($l5 + 3) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B558; }
$l7 = (\is_int($v64 = $l15 - $l14) ? $v64 : namespace\__sub64($l15, $l14));
$l3 = $l13;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B608; }
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1057717;
$l5 = 0;
$l7 = 45;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B608:
$l7 = ((($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? 0 : $l7;
$l5 = ($l19 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U((($l5 + 4294967295) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
if ((($l7 === 0))) { goto B556; }
namespace\__storeI328($l5, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B578:
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 3);
if (((namespace\__loadI328U($l4)))) { goto B554; }
$l5 = (namespace\__loadI32($l4 + 8));
$l13 = ($l5 + 3) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B555; }
$l3 = $l13;
if ((!namespace\__ltu64(((\is_int($v64 = $l15 - $l14) ? $v64 : namespace\__sub64($l15, $l14))), $l3))) { goto B653; }
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1057717;
$l5 = 0;
$l7 = 45;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B653:
$l14 = (\is_int($v64 = $l14 + $l3) ? $v64 : namespace\__add64($l14, $l3));
continue 1;
B577:
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1055829;
$l5 = 0;
$l7 = 34;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B576:
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, 7);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B552; }
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B560:
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
F929::run($l4, $l24, $l15, $l17);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B709; }
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
if (($l23)) { goto B721; }
namespace\f80($l19);
B721:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B709:
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l11 + 24)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l11)));
F929::run($l4, ($l24 + $l20) & 0xFFFFFFFF, $l16, $l16);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B553; }
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
if (($l23)) { goto B754; }
namespace\f80($l19);
B754:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B559:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B558:
namespace\f45(233969297, 397);
namespace\__trap();
B557:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B556:
namespace\f48(233969297, 425);
namespace\__trap();
B555:
namespace\f45(233969297, 441);
namespace\__trap();
B554:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B553:
if (($l23)) { goto B826; }
namespace\f80($l19);
B826:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l11 + 24)));
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l11)));
goto B403;
B552:
$l5 = (namespace\__loadI32($l4 + 8));
$l13 = ($l5 + 11) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B842; }
$l3 = $l13;
if ((!namespace\__ltu64(((\is_int($v64 = $l15 - $l14) ? $v64 : namespace\__sub64($l15, $l14))), $l3))) { goto B848; }
namespace\f80($l19);
namespace\f1966(($l4 + 40) & 0xFFFFFFFF);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1057717;
$l5 = 0;
$l7 = 45;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B848:
$l14 = (\is_int($v64 = $l14 + $l3) ? $v64 : namespace\__add64($l14, $l3));
continue 1;
B842:
break;
}
namespace\f45(233969297, 470);
namespace\__trap();
B522:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f80($l14);
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B471:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B470:
namespace\f45(233969297, 311);
namespace\__trap();
B461:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B460:
namespace\f45(233969297, 303);
namespace\__trap();
B450:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B449:
namespace\f45(233969297, 294);
namespace\__trap();
B404:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
namespace\f80($l14 & 4294967295);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B403:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1967::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, ($l4 + 104) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4)))) { goto B963; }
$l5 = (namespace\__loadI32($l4 + 8));
if ((($l5 >= 256))) { goto B970; }
if ((!(((namespace\__loadI64($l4 + 144)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B975; }
namespace\__storeI328((namespace\f69(($l4 + 136) & 0xFFFFFFFF, 1, 467938595)), $l5);
continue 1;
B975:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1057602;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B970:
if ((($l5 === 256))) { goto B85; }
$l13 = ($l5 + 4294967039) & 0xFFFFFFFF;
if ((($l13 < 29))) { goto B996; }
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1055864;
$l5 = 0;
$l7 = 29;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B996:
if ((($l13 > 28))) { goto B1012; }
$l19 = 0;
if ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 268435711)) { goto B1011; }
B1012:
$l19 = (($l5 + 4294967035) & 0xFFFFFFFF) >> (2 & 31);
B1011:
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, $l19);
if (((namespace\__loadI328U($l4)))) { goto B961; }
$l5 = (namespace\__loadI3216U(((((((($l13 < 28)) ? $l13 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1223464) & 0xFFFFFFFF)));
$t263 = namespace\__loadI32($l4 + 8);
$l13 = ($l5 + $t263) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B962; }
F1967::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, ($l4 + 72) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4)))) { goto B960; }
$l5 = (namespace\__loadI32($l4 + 8));
if ((($l5 <= 29))) { goto B1035; }
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1055894;
$l5 = 0;
$l7 = 31;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B1035:
F86::run($l4, ($l4 + 160) & 0xFFFFFFFF, $l10, $l6, (($l5 < 4)) ? 0 : ((($l5 + 4294967294) & 0xFFFFFFFF) >> (1 & 31)));
if (((namespace\__loadI328U($l4)))) { goto B958; }
$l19 = (namespace\__loadI3216U((((($l5 << (1 & 31)) & 0xFFFFFFFF) + 1244732) & 0xFFFFFFFF)));
$t274 = namespace\__loadI32($l4 + 8);
$l5 = ($l19 + $t274) & 0xFFFFFFFF;
if ((($l5 < $l19))) { goto B959; }
if ((($l5 === 0))) { goto B957; }
$l14 = (namespace\__loadI64($l4 + 144));
$l7 = $l5;
if (((($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B957; }
$l3 = $l13;
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B1069; }
if ((!namespace\__ltu64(((\is_int($v64 = $l8 - $l3) ? $v64 : namespace\__sub64($l8, $l3))), $l14))) { goto B1068; }
B1069:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1057602;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B1068:
$l7 = (\is_int($v64 = $l14 - $l7) ? $v64 : namespace\__sub64($l14, $l7));
$l5 = ((($l14 & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
$t284 = namespace\__loadI64($l4 + 144);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t284 ^ \PHP_INT_MIN)))) { goto B956; }
$l13 = (namespace\__loadI328U((((namespace\__loadI32($l4 + 136)) + $l5) & 0xFFFFFFFF)));
namespace\__storeI328((namespace\f69(($l4 + 136) & 0xFFFFFFFF, 1, 467938595)), $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
break;
}
B963:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B962:
namespace\f45(233969297, 573);
namespace\__trap();
B961:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B960:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B959:
namespace\f45(233969297, 601);
namespace\__trap();
B958:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l13 = (namespace\__loadI32($l4 + 8));
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B957:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1053474;
$l5 = 0;
$l7 = 36;
if (((((int)(((namespace\__loadI64($l4 + 152)) === 0))) === 0))) { goto B87; }
goto B86;
B956:
namespace\f48(233969297, 643);
namespace\__trap();
B87:
namespace\f80((namespace\__loadI6432U($l4 + 136)));
B86:
namespace\__storeI64($l0 + 24, $l3);
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, $l13);
namespace\__storeI328($l0, 1);
goto B25;
B85:
namespace\f1966(($l4 + 72) & 0xFFFFFFFF);
namespace\f1966(($l4 + 104) & 0xFFFFFFFF);
continue 1;
}
B25:
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
