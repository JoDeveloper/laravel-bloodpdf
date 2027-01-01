<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F259 {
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
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
namespace\__store24($l0 + 8, 0, 21, 1055335);
namespace\__storeI328($l0, 1);
goto B25;
B26:
$l5 = (namespace\__loadI328U($l1));
if (((($l5 & 15) === 8))) { goto B36; }
namespace\__store24($l0 + 8, 0, 35, 1059268);
namespace\__storeI328($l0, 1);
goto B25;
B36:
$t3 = namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t4 = ($l5 << (8 & 31)) & 0xFFFFFFFF;
$l5 = $t3;
if ((((namespace\__remu(($t4 | $l5), 31)) === 0))) { goto B48; }
namespace\__store24($l0 + 8, 0, 28, 1055012);
namespace\__storeI328($l0, 1);
goto B25;
B48:
if (((($l5 & 32) === 0))) { goto B61; }
namespace\__store24($l0 + 8, 0, 42, 1089339);
namespace\__storeI328($l0, 1);
goto B25;
B61:
namespace\__storeI64($l4 + 224, 0);
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI64($l4 + 248, 0);
$l6 = (\is_int($v64 = $l2 + -6) ? $v64 : namespace\__add64($l2, -6));
namespace\__storeI64($l4 + 232, $l6);
$l7 = namespace\__add64(($l6 << (1 & 63)), 64);
$l8 = ((($l3 ^ \PHP_INT_MIN) < (134217728 ^ \PHP_INT_MIN))) ? $l3 : 134217728;
namespace\f97(($l4 + 200) & 0xFFFFFFFF, ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l7 : $l8);
$l9 = ($l1 + 6) & 0xFFFFFFFF;
$l10 = ($l1 + 2) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l11)) { goto B94; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 1);
if (((namespace\__loadI328U($l4 + 8)))) { goto B109; }
$l12 = (namespace\__loadI32($l4 + 16));
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 2);
if (((namespace\__loadI328U($l4 + 8)))) { goto B108; }
$t14 = (namespace\__loadI32($l4 + 16));
if ($t14 === 0) { goto B107; } elseif ($t14 === 1) { goto B105; } elseif ($t14 === 2) { goto B93; } else { goto B106; }
B109:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B83; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B83;
B108:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B83; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B83;
B107:
$l3 = (namespace\__loadI64($l4 + 224));
$l5 = ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t30 = namespace\__loadI32($l4 + 244);
$l13 = (0 - ($t30 & 4294967288)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B158; }
$l7 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B98; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l3 = $l7;
continue 1;
}
B158:
namespace\__storeI64($l4 + 240, 0);
$l14 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B99; }
$l15 = (namespace\__loadI64($l4 + 232));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B176; }
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B181; }
$l7 = 0;
$l13 = 1055969;
$l10 = 0;
$l3 = 30;
goto B84;
B181:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 30;
$l10 = 0;
$l13 = 1055969;
goto B88;
B176:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B100; }
$l7 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B101; }
$l16 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B102; }
$l17 = (\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B103; }
$t43 = namespace\__loadI648U((($l10 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = namespace\__loadI648U((($l10 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = (namespace\__loadI648U((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF))) << (8 & 63);
$l17 = (namespace\__loadI648U((($l10 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l7 = $l16 | $l17;
if (((((($t43 << (8 & 63)) | $t44) ^ $l7) === 65535))) { goto B209; }
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B219; }
$l7 = 0;
$l13 = 1056245;
goto B85;
B219:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 35;
$l10 = 0;
$l13 = 1056245;
goto B88;
B209:
$l18 = (\is_int($v64 = $l7 + $l14) ? $v64 : namespace\__add64($l7, $l14));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B234; }
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B238; }
$l7 = 0;
$l13 = 1050558;
goto B86;
B238:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 34;
$l10 = 0;
$l13 = 1050558;
goto B88;
B234:
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B254; }
$t56 = namespace\__loadI64($l4 + 208);
if ((namespace\__ltu64(((\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7))), $t56))) { goto B254; }
$l14 = (\is_int($v64 = $l16 + $l17) ? $v64 : namespace\__add64($l16, $l17));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l7))) { goto B253; }
if ((!namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l3 + $l7) ? $v64 : namespace\__add64($l3, $l7))), 4)), $l6))) { goto B104; }
$l13 = (namespace\__loadI328U($l5));
namespace\__storeI328((namespace\f74(($l4 + 200) & 0xFFFFFFFF, 1, 467938595)), $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B254:
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B87; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B89;
B253:
namespace\__storeI64($l4 + 224, $l18);
$l11 = $l12;
continue 1;
B106:
$l7 = 0;
$l13 = 1088086;
$l10 = 0;
$l3 = 28;
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B83; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B83;
B105:
$l7 = (F292::run(288, 1, 467938595));
$l13 = ($l7 & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l13, 8, 288);
$l5 = ($l13 + 144) & 0xFFFFFFFF;
$l3 = 112;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B307; }
$l5 = ($l13 + 256) & 0xFFFFFFFF;
$l3 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B312; }
namespace\__storeI328($l5, 7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B312:
F893::run(($l4 + 72) & 0xFFFFFFFF, $l13, 288, 288);
namespace\f85($l7 & 4294967295);
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 72)));
$l3 = (F292::run(32, 1, 467938595));
$l5 = ($l3 & 0xFFFFFFFF);
namespace\__storeI64($l5 + 24, 361700864190383365);
namespace\__storeI64($l5 + 16, 361700864190383365);
namespace\__storeI64($l5 + 8, 361700864190383365);
namespace\__storeI64($l5, 361700864190383365);
F893::run(($l4 + 40) & 0xFFFFFFFF, $l5, 32, 32);
namespace\f85($l3 & 4294967295);
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 40)));
goto B92;
B307:
namespace\__storeI328($l5, 9);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B104:
namespace\f48(233969297, 215);
namespace\__trap();
B103:
namespace\f48(233969297, 156);
namespace\__trap();
B102:
namespace\f48(233969297, 148);
namespace\__trap();
B101:
namespace\f48(233969297, 138);
namespace\__trap();
B100:
namespace\f48(233969297, 132);
namespace\__trap();
B99:
namespace\f45(233969297, 119);
namespace\__trap();
B98:
namespace\f45(233969297, 95);
namespace\__trap();
B94:
$l7 = (namespace\__loadI64($l4 + 216));
$l3 = (namespace\__loadI64($l4 + 208));
$l10 = (namespace\__loadI32($l4 + 204));
$l13 = (namespace\__loadI32($l4 + 200));
goto B82;
B93:
namespace\__storeI32($l4 + 96, 1);
namespace\__storeI32($l4 + 64, 1);
namespace\__zero24($l4 + 72);
namespace\__storeI64($l4 + 168, 0);
namespace\__storeI64($l4 + 176, 0);
namespace\__storeI64($l4 + 184, 0);
namespace\__storeI64($l4 + 40, 0);
namespace\__storeI64($l4 + 48, 0);
namespace\__storeI64($l4 + 56, 0);
namespace\__storeI64($l4 + 136, 0);
namespace\__storeI64($l4 + 144, 0);
namespace\__storeI64($l4 + 152, 0);
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 64)));
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 5);
if ((((namespace\__loadI328U($l4 + 8)) === 0))) { goto B408; }
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B83; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B83;
B408:
$l5 = (namespace\__loadI32($l4 + 16));
$l19 = ($l5 + 257) & 0xFFFFFFFF;
if ((($l19 < $l5))) { goto B429; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 5);
if ((((namespace\__loadI328U($l4 + 8)) === 0))) { goto B436; }
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B83; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B83;
B436:
$l5 = ((namespace\__loadI32($l4 + 16)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B457; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 4);
if (((namespace\__loadI328U($l4 + 8)))) { goto B466; }
$l20 = (namespace\__loadI32($l4 + 16));
$l13 = ($l20 + 4) & 0xFFFFFFFF;
if ((($l13 < $l20))) { goto B463; }
$l18 = $l19;
$l17 = $l5;
$l14 = (namespace\f267(19, 1, 467938595));
$l20 = ($l14 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l5))) { goto B464; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 3);
if (((namespace\__loadI328U($l4 + 8)))) { goto B465; }
$t116 = namespace\__loadI328U(((((($l5 < 18)) ? $l5 : 18) + 1243768) & 0xFFFFFFFF));
$t117 = namespace\__loadI32($l4 + 16);
namespace\__storeI328((($l20 + $t116) & 0xFFFFFFFF), $t117);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B466:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B83; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B83;
B465:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f85($l14 & 4294967295);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B464:
F893::run(($l4 + 104) & 0xFFFFFFFF, $l20, 19, 19);
namespace\f85($l14 & 4294967295);
$l15 = (\is_int($v64 = $l17 + $l18) ? $v64 : namespace\__add64($l17, $l18));
$l21 = (int)(($l15 === 0));
if ((($l21 === 0))) { goto B534; }
$l20 = 0;
$l22 = 1298688;
goto B533;
B534:
$l22 = ((namespace\f267($l15, 1, 467938595)) & 0xFFFFFFFF);
$l20 = $l22;
B533:
$l23 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B554; }
F1942::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 104) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4 + 8)))) { goto B559; }
$l5 = (namespace\__loadI32($l4 + 16));
if ((($l5 >= 16))) { goto B558; }
namespace\__storeI328((($l20 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B559:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f85($l20);
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B558:
$t146 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ($t146 === 0) { goto B594; } elseif ($t146 === 1) { goto B593; } elseif ($t146 === 2) { goto B590; } else { goto B592; }
B594:
if ((($l14 !== 0))) { goto B598; }
namespace\f85($l20);
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B605; }
$l7 = 0;
$l13 = 1052190;
goto B86;
B605:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 34;
$l10 = 0;
$l13 = 1052190;
goto B88;
B598:
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 2);
if (((namespace\__loadI328U($l4 + 8)))) { goto B621; }
$l5 = (namespace\__loadI32($l4 + 16));
$l24 = ($l5 + 3) & 0xFFFFFFFF;
if ((($l24 < $l5))) { goto B553; }
$l13 = ($l14 & 0xFFFFFFFF);
$l5 = ($l20 + $l13) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U((($l23 + $l13) & 0xFFFFFFFF)));
$l16 = $l24;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l14 + $l3) ? $v64 : namespace\__add64($l14, $l3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B591; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B591; }
namespace\__storeI328($l5, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B621:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f85($l20);
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B593:
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 3);
if (((namespace\__loadI328U($l4 + 8)))) { goto B669; }
$l5 = (namespace\__loadI32($l4 + 16));
$l13 = ($l5 + 3) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B552; }
$l3 = (\is_int($v64 = $l14 + $l13) ? $v64 : namespace\__add64($l14, $l13));
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l3 : $l15;
continue 1;
B669:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f85($l20);
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B592:
namespace\f85($l20);
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B705; }
$l7 = 0;
$l13 = 1055474;
goto B86;
B705:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 34;
$l10 = 0;
$l13 = 1055474;
goto B88;
B591:
$l14 = $l7;
continue 1;
B590:
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 7);
if ((((namespace\__loadI328U($l4 + 8)) === 0))) { goto B551; }
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f85($l20);
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B554:
namespace\f1941(($l4 + 104) & 0xFFFFFFFF);
F893::run(($l4 + 168) & 0xFFFFFFFF, $l22, $l15, $l18);
namespace\f1941(($l4 + 72) & 0xFFFFFFFF);
F893::run(($l4 + 8) & 0xFFFFFFFF, ($l22 + $l19) & 0xFFFFFFFF, $l17, $l17);
if (($l21)) { goto B750; }
namespace\f85($l20);
B750:
namespace\f1941(($l4 + 40) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 8)));
goto B92;
B553:
namespace\f45(233969297, 394);
namespace\__trap();
B552:
namespace\f45(233969297, 443);
namespace\__trap();
B551:
$l5 = (namespace\__loadI32($l4 + 16));
$l13 = ($l5 + 11) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B772; }
$l3 = (\is_int($v64 = $l14 + $l13) ? $v64 : namespace\__add64($l14, $l13));
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l3 : $l15;
continue 1;
B772:
break;
}
namespace\f45(233969297, 468);
namespace\__trap();
B463:
namespace\f45(233969297, 309);
namespace\__trap();
B457:
namespace\f45(233969297, 301);
namespace\__trap();
B429:
namespace\f45(233969297, 292);
namespace\__trap();
B92:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1942::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 168) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4 + 8)))) { goto B804; }
$l5 = (namespace\__loadI32($l4 + 16));
if ((($l5 >= 256))) { goto B802; }
if (((((namespace\__loadI64($l4 + 208)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B803; }
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B87; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B89;
B804:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B803:
namespace\__storeI328((namespace\f74(($l4 + 200) & 0xFFFFFFFF, 1, 467938595)), $l5);
continue 1;
B802:
if ((($l5 === 256))) { goto B796; }
$l13 = ($l5 + 4294967039) & 0xFFFFFFFF;
if ((($l13 < 29))) { goto B847; }
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B853; }
$l7 = 0;
$l13 = 1055509;
$l10 = 0;
$l3 = 29;
goto B84;
B853:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 29;
$l10 = 0;
$l13 = 1055509;
goto B88;
B847:
if ((($l13 > 28))) { goto B871; }
$l20 = 0;
if ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 268435711)) { goto B870; }
B871:
$l20 = (($l5 + 4294967035) & 0xFFFFFFFF) >> (2 & 31);
B870:
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, $l20);
if (((namespace\__loadI328U($l4 + 8)))) { goto B885; }
$l5 = (namespace\__loadI3216U(((((((($l13 < 28)) ? $l13 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1225664) & 0xFFFFFFFF)));
$t222 = namespace\__loadI32($l4 + 16);
$l13 = ($l5 + $t222) & 0xFFFFFFFF;
if ((($l13 < $l5))) { goto B881; }
F1942::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 136) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4 + 8)))) { goto B884; }
$l5 = (namespace\__loadI32($l4 + 16));
if ((($l5 <= 29))) { goto B882; }
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B883; }
$l7 = 0;
$l13 = 1055539;
$l10 = 0;
$l3 = 31;
goto B84;
B885:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B884:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B883:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 31;
$l10 = 0;
$l13 = 1055539;
goto B88;
B882:
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, (($l5 < 4)) ? 0 : ((($l5 + 4294967294) & 0xFFFFFFFF) >> (1 & 31)));
if (((namespace\__loadI328U($l4 + 8)))) { goto B958; }
$l20 = (namespace\__loadI3216U((((($l5 << (1 & 31)) & 0xFFFFFFFF) + 1243788) & 0xFFFFFFFF)));
$t248 = namespace\__loadI32($l4 + 16);
$l5 = ($l20 + $t248) & 0xFFFFFFFF;
if ((($l5 < $l20))) { goto B798; }
if ((($l5 === 0))) { goto B957; }
$l14 = (namespace\__loadI64($l4 + 208));
$l7 = $l5;
if (((($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B957; }
$l3 = $l13;
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B975; }
if ((!namespace\__ltu64(((\is_int($v64 = $l8 - $l3) ? $v64 : namespace\__sub64($l8, $l3))), $l14))) { goto B956; }
B975:
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B87; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B89;
B958:
$l7 = (namespace\__loadI64($l4 + 32));
$l3 = (namespace\__loadI64($l4 + 24));
$l10 = (namespace\__loadI32($l4 + 20));
$l13 = (namespace\__loadI32($l4 + 16));
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B84; }
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B84;
B957:
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B1010; }
$l7 = 0;
$l13 = 1053158;
$l10 = 0;
$l3 = 36;
goto B84;
B1010:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
$l3 = 36;
$l10 = 0;
$l13 = 1053158;
goto B88;
B956:
$l7 = (\is_int($v64 = $l14 - $l7) ? $v64 : namespace\__sub64($l14, $l7));
$l5 = ((($l14 & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
$t269 = namespace\__loadI64($l4 + 208);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t269 ^ \PHP_INT_MIN)))) { goto B797; }
$l13 = (namespace\__loadI328U((((namespace\__loadI32($l4 + 200)) + $l5) & 0xFFFFFFFF)));
namespace\__storeI328((namespace\f74(($l4 + 200) & 0xFFFFFFFF, 1, 467938595)), $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B881:
break;
}
namespace\f45(233969297, 565);
namespace\__trap();
B798:
namespace\f45(233969297, 593);
namespace\__trap();
B797:
namespace\f48(233969297, 635);
namespace\__trap();
B796:
namespace\f1941(($l4 + 136) & 0xFFFFFFFF);
namespace\f1941(($l4 + 168) & 0xFFFFFFFF);
$l11 = $l12;
continue 1;
}
B89:
$l3 = 35;
$l10 = 0;
$l13 = 1057175;
B88:
$l7 = 0;
goto B84;
B87:
$l7 = 0;
$l13 = 1057175;
goto B85;
B86:
$l10 = 0;
$l3 = 34;
goto B84;
B85:
$l10 = 0;
$l3 = 35;
B84:
if (($l11)) { goto B82; }
B83:
namespace\__storeI64($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI32($l0 + 12, $l10);
namespace\__storeI32($l0 + 8, $l13);
namespace\__storeI328($l0, 1);
goto B25;
B82:
$l5 = (namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((((F1683::run((($l3 === 0)) ? 1298688 : $l13, $l3)) === (((($l5 ^ (namespace\__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (namespace\__rotl32($l5, 32 - (8 & 31))))))) { goto B1094; }
if ((($l7 === 0))) { goto B1098; }
namespace\f85($l13);
B1098:
namespace\__store24($l0 + 8, 0, 31, 1056589);
namespace\__storeI328($l0, 1);
goto B25;
B1094:
namespace\__storeI64($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI32($l0 + 12, $l10);
namespace\__storeI32($l0 + 8, $l13);
namespace\__storeI328($l0, 0);
B25:
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
}
}
