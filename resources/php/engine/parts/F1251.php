<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1251 {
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
$l4 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B29; }
namespace\__store24($l0 + 8, 0, 21, 1055576);
namespace\__storeI328($l0, 1);
goto B28;
B29:
$l5 = (namespace\__loadI328U($l1));
if (((($l5 & 15) === 8))) { goto B39; }
namespace\__store24($l0 + 8, 0, 35, 1059627);
namespace\__storeI328($l0, 1);
goto B28;
B39:
$t3 = namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t4 = ($l5 << (8 & 31)) & 0xFFFFFFFF;
$l5 = $t3;
if ((((namespace\__remu(($t4 | $l5), 31)) === 0))) { goto B51; }
namespace\__store24($l0 + 8, 0, 28, 1055253);
namespace\__storeI328($l0, 1);
goto B28;
B51:
if (((($l5 & 32) === 0))) { goto B64; }
namespace\__store24($l0 + 8, 0, 42, 1089989);
namespace\__storeI328($l0, 1);
goto B28;
B64:
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI64($l4 + 256, 0);
namespace\__storeI64($l4 + 264, 0);
$l6 = (\is_int($v64 = $l2 + -6) ? $v64 : namespace\__add64($l2, -6));
namespace\__storeI64($l4 + 248, $l6);
$l7 = namespace\__add64(($l6 << (1 & 63)), 64);
$l8 = ((($l3 ^ \PHP_INT_MIN) < (134217728 ^ \PHP_INT_MIN))) ? $l3 : 134217728;
namespace\f97(($l4 + 216) & 0xFFFFFFFF, ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l7 : $l8);
$l9 = ($l1 + 6) & 0xFFFFFFFF;
$l10 = ($l1 + 2) & 0xFFFFFFFF;
$l11 = ((($l4 + 40) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ((($l4 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ($l4 + 8) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l14)) { goto B95; }
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 1);
if (((namespace\__loadI328U($l4)))) { goto B94; }
$l14 = (namespace\__loadI32($l4 + 8));
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 2);
if (((namespace\__loadI328U($l4)))) { goto B105; }
$l5 = (namespace\__loadI32($l4 + 8));
if (($l5)) { goto B117; }
$l3 = (namespace\__loadI64($l4 + 240));
$l5 = ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadI32($l4 + 260);
$l15 = (0 - ($t16 & 4294967288)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B127; }
$l7 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B109; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l3 = $l7;
continue 1;
}
B127:
namespace\__storeI64($l4 + 256, 0);
$l16 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l16 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B110; }
$l17 = (namespace\__loadI64($l4 + 248));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B145; }
$l3 = 0;
$l15 = 1056210;
$l5 = 0;
$l7 = 30;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B145:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B111; }
$l7 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B112; }
$l18 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B113; }
$l19 = (\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B114; }
$t28 = namespace\__loadI648U((($l10 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t29 = namespace\__loadI648U((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l18 = (namespace\__loadI648U((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF))) << (8 & 63);
$l19 = (namespace\__loadI648U((($l10 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l7 = $l18 | $l19;
if (((((($t28 << (8 & 63)) | $t29) ^ $l7) === 65535))) { goto B170; }
$l3 = 0;
$l15 = 1056486;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B170:
$l20 = (\is_int($v64 = $l7 + $l16) ? $v64 : namespace\__add64($l7, $l16));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B189; }
$l3 = 0;
$l15 = 1050558;
$l5 = 0;
$l7 = 34;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B189:
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B115; }
$t39 = namespace\__loadI64($l4 + 224);
if ((namespace\__ltu64(((\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7))), $t39))) { goto B115; }
$l16 = (\is_int($v64 = $l18 + $l19) ? $v64 : namespace\__add64($l18, $l19));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l7))) { goto B209; }
if ((!namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l3 + $l7) ? $v64 : namespace\__add64($l3, $l7))), 4)), $l6))) { goto B116; }
$l15 = (namespace\__loadI328U($l5));
namespace\__storeI328((namespace\f74(($l4 + 216) & 0xFFFFFFFF, 1, 467938595)), $l15);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B209:
namespace\__storeI64($l4 + 240, $l20);
continue 1;
B117:
if ((($l5 === 1))) { goto B228; }
if ((($l5 !== 2))) { goto B231; }
$l21 = 1;
$l3 = 0;
$l15 = 0;
$l22 = 0;
$l7 = 0;
goto B93;
B231:
$l3 = 0;
$l15 = 1088688;
$l5 = 0;
$l7 = 28;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B228:
$l16 = (F271::run(288, 1, 467938595));
$l21 = ($l16 & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l21, 8, 288);
$l15 = ($l21 + 144) & 0xFFFFFFFF;
$l3 = 112;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B259; }
$l15 = ($l21 + 256) & 0xFFFFFFFF;
$l3 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B264; }
namespace\__storeI328($l15, 7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
B264:
F894::run($l4, $l21, 288, 288);
$l15 = (namespace\__loadI32($l4 + 8));
if (((namespace\__loadI328U($l4)))) { goto B256; }
$l23 = (namespace\__loadI32($l4 + 36));
$l21 = (namespace\__loadI32($l4 + 32));
$l7 = (namespace\__loadI64($l4 + 24));
$l3 = (namespace\__loadI64($l4 + 16));
$l22 = (namespace\__loadI32($l4 + 12));
namespace\f85($l16 & 4294967295);
goto B93;
B259:
namespace\__storeI328($l15, 9);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
B256:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
namespace\f85($l16 & 4294967295);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B116:
namespace\f48(233969297, 215);
namespace\__trap();
B115:
$l3 = 0;
$l15 = 1057452;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B114:
namespace\f48(233969297, 156);
namespace\__trap();
B113:
namespace\f48(233969297, 148);
namespace\__trap();
B112:
namespace\f48(233969297, 138);
namespace\__trap();
B111:
namespace\f48(233969297, 132);
namespace\__trap();
B110:
namespace\f45(233969297, 119);
namespace\__trap();
B109:
namespace\f45(233969297, 95);
namespace\__trap();
B105:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B95:
$l7 = (namespace\__loadI64($l4 + 232));
$l10 = (namespace\__loadI32($l4 + 220));
$l5 = (namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32($l4 + 216));
$l3 = (namespace\__loadI64($l4 + 224));
if ((((F860::run((($l3 === 0)) ? 1299392 : $l15, $l3)) === (((($l5 ^ (namespace\__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (namespace\__rotl32($l5, 32 - (8 & 31))))))) { goto B361; }
if ((($l7 === 0))) { goto B369; }
namespace\f85($l15);
B369:
namespace\__store24($l0 + 8, 0, 31, 1056866);
namespace\__storeI328($l0, 1);
goto B28;
B361:
namespace\__storeI64($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI32($l0 + 12, $l10);
namespace\__storeI32($l0 + 8, $l15);
namespace\__storeI328($l0, 0);
goto B28;
B94:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
if ((((namespace\__loadI64($l4 + 232)) === 0))) { goto B91; }
goto B92;
B93:
namespace\__storeI32($l4 + 212, $l23);
namespace\__storeI32($l4 + 208, $l21);
namespace\__storeI64($l4 + 200, $l7);
namespace\__storeI64($l4 + 192, $l3);
namespace\__storeI32($l4 + 188, $l22);
namespace\__storeI32($l4 + 184, $l15);
$l21 = 1;
if ((($l5 === 1))) { goto B411; }
$l3 = 0;
$l15 = 0;
$l22 = 0;
$l7 = 0;
goto B410;
B411:
$l16 = (F271::run(32, 1, 467938595));
$l15 = ($l16 & 0xFFFFFFFF);
namespace\__storeI64($l15 + 24, 361700864190383365);
namespace\__storeI64($l15 + 16, 361700864190383365);
namespace\__storeI64($l15 + 8, 361700864190383365);
namespace\__storeI64($l15, 361700864190383365);
F894::run($l4, $l15, 32, 32);
$l15 = (namespace\__loadI32($l4 + 8));
if (((namespace\__loadI328U($l4)))) { goto B409; }
$l24 = (namespace\__loadI32($l4 + 36));
$l21 = (namespace\__loadI32($l4 + 32));
$l7 = (namespace\__loadI64($l4 + 24));
$l3 = (namespace\__loadI64($l4 + 16));
$l22 = (namespace\__loadI32($l4 + 12));
namespace\f85($l16 & 4294967295);
B410:
namespace\__storeI32($l4 + 180, $l24);
namespace\__storeI32($l4 + 176, $l21);
namespace\__storeI64($l4 + 168, $l7);
namespace\__storeI64($l4 + 160, $l3);
namespace\__storeI32($l4 + 156, $l22);
namespace\__storeI32($l4 + 152, $l15);
if ((($l5 !== 2))) { goto B408; }
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 5);
if (((namespace\__loadI328U($l4)))) { goto B455; }
$l5 = (namespace\__loadI32($l4 + 8));
$l25 = ($l5 + 257) & 0xFFFFFFFF;
if ((($l25 < $l5))) { goto B454; }
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 5);
if (((namespace\__loadI328U($l4)))) { goto B466; }
$l5 = ((namespace\__loadI32($l4 + 8)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B465; }
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 4);
if (((namespace\__loadI328U($l4)))) { goto B476; }
$l21 = (namespace\__loadI32($l4 + 8));
$l15 = ($l21 + 4) & 0xFFFFFFFF;
if ((($l15 < $l21))) { goto B475; }
$l19 = $l25;
$l18 = $l5;
$l16 = (namespace\f272(19, 1, 467938595));
$l21 = ($l16 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l5))) { goto B491; }
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 3);
if (((namespace\__loadI328U($l4)))) { goto B497; }
$t114 = namespace\__loadI328U(((((($l5 < 18)) ? $l5 : 18) + 1244472) & 0xFFFFFFFF));
$t115 = namespace\__loadI32($l4 + 8);
namespace\__storeI328((($l21 + $t114) & 0xFFFFFFFF), $t115);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B497:
break;
}
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f85($l16 & 4294967295);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B491:
F894::run($l4, $l21, 19, 19);
$l16 = $l16 & 4294967295;
if (((namespace\__loadI328U($l4)))) { goto B527; }
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l13 + 24)));
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l13 + 16)));
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l13)));
namespace\f85($l16);
$l17 = (\is_int($v64 = $l18 + $l19) ? $v64 : namespace\__add64($l18, $l19));
$l26 = (int)(($l17 === 0));
if ((($l26 === 0))) { goto B541; }
$l21 = 0;
$l27 = 1299392;
goto B540;
B541:
$l27 = ((namespace\f272($l17, 1, 467938595)) & 0xFFFFFFFF);
$l21 = $l27;
B540:
$l22 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B566; }
F1945::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, ($l4 + 120) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4)))) { goto B565; }
$l5 = (namespace\__loadI32($l4 + 8));
if ((($l5 >= 16))) { goto B573; }
namespace\__storeI328((($l21 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
B573:
$t135 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ($t135 === 0) { goto B585; } elseif ($t135 === 1) { goto B584; } elseif ($t135 === 2) { goto B582; } else { goto B583; }
B585:
if ((($l16 !== 0))) { goto B589; }
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1052431;
$l5 = 0;
$l7 = 34;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B589:
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 2);
if (((namespace\__loadI328U($l4)))) { goto B563; }
$l5 = (namespace\__loadI32($l4 + 8));
$l15 = ($l5 + 3) & 0xFFFFFFFF;
if ((($l15 < $l5))) { goto B564; }
$l7 = (\is_int($v64 = $l17 - $l16) ? $v64 : namespace\__sub64($l17, $l16));
$l3 = $l15;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B614; }
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1057567;
$l5 = 0;
$l7 = 45;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B614:
$l7 = ((($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? 0 : $l7;
$l15 = ($l16 & 0xFFFFFFFF);
$l5 = ($l21 + $l15) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U((($l22 + $l15) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
if ((($l7 === 0))) { goto B562; }
namespace\__storeI328($l5, $l15);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B584:
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 3);
if (((namespace\__loadI328U($l4)))) { goto B560; }
$l5 = (namespace\__loadI32($l4 + 8));
$l15 = ($l5 + 3) & 0xFFFFFFFF;
if ((($l15 < $l5))) { goto B561; }
$l3 = $l15;
if ((!namespace\__ltu64(((\is_int($v64 = $l17 - $l16) ? $v64 : namespace\__sub64($l17, $l16))), $l3))) { goto B660; }
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1057567;
$l5 = 0;
$l7 = 45;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B660:
$l16 = (\is_int($v64 = $l16 + $l3) ? $v64 : namespace\__add64($l16, $l3));
continue 1;
B583:
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1055715;
$l5 = 0;
$l7 = 34;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B582:
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, 7);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B558; }
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B566:
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
F894::run(($l4 + 80) & 0xFFFFFFFF, $l27, $l17, $l19);
if ((((namespace\__loadI328U($l4 + 80)) === 0))) { goto B716; }
$l3 = (namespace\__loadI64($l4 + 104));
$l7 = (namespace\__loadI64($l4 + 96));
$l5 = (namespace\__loadI32($l4 + 92));
$l15 = (namespace\__loadI32($l4 + 88));
if (($l26)) { goto B728; }
namespace\f85($l21);
B728:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B716:
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 208, (namespace\__loadI64($l12 + 24)));
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l12)));
F894::run(($l4 + 40) & 0xFFFFFFFF, ($l27 + $l25) & 0xFFFFFFFF, $l18, $l18);
if ((((namespace\__loadI328U($l4 + 40)) === 0))) { goto B559; }
$l3 = (namespace\__loadI64($l4 + 64));
$l7 = (namespace\__loadI64($l4 + 56));
$l5 = (namespace\__loadI32($l4 + 52));
$l15 = (namespace\__loadI32($l4 + 48));
if (($l26)) { goto B761; }
namespace\f85($l21);
B761:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944($l12);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B565:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B564:
namespace\f45(233969297, 397);
namespace\__trap();
B563:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B562:
namespace\f48(233969297, 425);
namespace\__trap();
B561:
namespace\f45(233969297, 441);
namespace\__trap();
B560:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B559:
if (($l26)) { goto B833; }
namespace\f85($l21);
B833:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l11 + 24)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l11)));
goto B408;
B558:
$l5 = (namespace\__loadI32($l4 + 8));
$l15 = ($l5 + 11) & 0xFFFFFFFF;
if ((($l15 < $l5))) { goto B849; }
$l3 = $l15;
if ((!namespace\__ltu64(((\is_int($v64 = $l17 - $l16) ? $v64 : namespace\__sub64($l17, $l16))), $l3))) { goto B855; }
namespace\f85($l21);
namespace\f1944(($l4 + 120) & 0xFFFFFFFF);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1057567;
$l5 = 0;
$l7 = 45;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B855:
$l16 = (\is_int($v64 = $l16 + $l3) ? $v64 : namespace\__add64($l16, $l3));
continue 1;
B849:
break;
}
namespace\f45(233969297, 470);
namespace\__trap();
B527:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f85($l16);
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B476:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B475:
namespace\f45(233969297, 311);
namespace\__trap();
B466:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B465:
namespace\f45(233969297, 303);
namespace\__trap();
B455:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B454:
namespace\f45(233969297, 294);
namespace\__trap();
B409:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
namespace\f85($l16 & 4294967295);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B408:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1945::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, ($l4 + 184) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4)))) { goto B970; }
$l5 = (namespace\__loadI32($l4 + 8));
if ((($l5 >= 256))) { goto B977; }
if ((!(((namespace\__loadI64($l4 + 224)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B982; }
namespace\__storeI328((namespace\f74(($l4 + 216) & 0xFFFFFFFF, 1, 467938595)), $l5);
continue 1;
B982:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1057452;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B977:
if ((($l5 === 256))) { goto B90; }
$l15 = ($l5 + 4294967039) & 0xFFFFFFFF;
if ((($l15 < 29))) { goto B1003; }
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1055750;
$l5 = 0;
$l7 = 29;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B1003:
if ((($l15 > 28))) { goto B1019; }
$l21 = 0;
if ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 268435711)) { goto B1018; }
B1019:
$l21 = (($l5 + 4294967035) & 0xFFFFFFFF) >> (2 & 31);
B1018:
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, $l21);
if (((namespace\__loadI328U($l4)))) { goto B968; }
$l5 = (namespace\__loadI3216U(((((((($l15 < 28)) ? $l15 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1225816) & 0xFFFFFFFF)));
$t263 = namespace\__loadI32($l4 + 8);
$l15 = ($l5 + $t263) & 0xFFFFFFFF;
if ((($l15 < $l5))) { goto B969; }
F1945::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, ($l4 + 152) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l4)))) { goto B967; }
$l5 = (namespace\__loadI32($l4 + 8));
if ((($l5 <= 29))) { goto B1042; }
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1055780;
$l5 = 0;
$l7 = 31;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B1042:
F91::run($l4, ($l4 + 240) & 0xFFFFFFFF, $l10, $l6, (($l5 < 4)) ? 0 : ((($l5 + 4294967294) & 0xFFFFFFFF) >> (1 & 31)));
if (((namespace\__loadI328U($l4)))) { goto B965; }
$l21 = (namespace\__loadI3216U((((($l5 << (1 & 31)) & 0xFFFFFFFF) + 1244492) & 0xFFFFFFFF)));
$t274 = namespace\__loadI32($l4 + 8);
$l5 = ($l21 + $t274) & 0xFFFFFFFF;
if ((($l5 < $l21))) { goto B966; }
if ((($l5 === 0))) { goto B964; }
$l16 = (namespace\__loadI64($l4 + 224));
$l7 = $l5;
if (((($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B964; }
$l3 = $l15;
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B1076; }
if ((!namespace\__ltu64(((\is_int($v64 = $l8 - $l3) ? $v64 : namespace\__sub64($l8, $l3))), $l16))) { goto B1075; }
B1076:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1057452;
$l5 = 0;
$l7 = 35;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B1075:
$l7 = (\is_int($v64 = $l16 - $l7) ? $v64 : namespace\__sub64($l16, $l7));
$l5 = ((($l16 & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
$t284 = namespace\__loadI64($l4 + 224);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t284 ^ \PHP_INT_MIN)))) { goto B963; }
$l15 = (namespace\__loadI328U((((namespace\__loadI32($l4 + 216)) + $l5) & 0xFFFFFFFF)));
namespace\__storeI328((namespace\f74(($l4 + 216) & 0xFFFFFFFF, 1, 467938595)), $l15);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
break;
}
B970:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B969:
namespace\f45(233969297, 573);
namespace\__trap();
B968:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B967:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B966:
namespace\f45(233969297, 601);
namespace\__trap();
B965:
$l3 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l15 = (namespace\__loadI32($l4 + 8));
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B964:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
$l3 = 0;
$l15 = 1053399;
$l5 = 0;
$l7 = 36;
if (((((int)(((namespace\__loadI64($l4 + 232)) === 0))) === 0))) { goto B92; }
goto B91;
B963:
namespace\f48(233969297, 643);
namespace\__trap();
B92:
namespace\f85((namespace\__loadI6432U($l4 + 216)));
B91:
namespace\__storeI64($l0 + 24, $l3);
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, $l15);
namespace\__storeI328($l0, 1);
goto B28;
B90:
namespace\f1944(($l4 + 152) & 0xFFFFFFFF);
namespace\f1944(($l4 + 184) & 0xFFFFFFFF);
continue 1;
}
B28:
$__bloodpdfEngineG0 = ($l4 + 272) & 0xFFFFFFFF;
}
}
