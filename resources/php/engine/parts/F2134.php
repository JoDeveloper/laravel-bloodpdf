<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2134 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l6 = ($__bloodpdfEngineG0 - 4192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l0 + 736);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B17; }
$l3 = ((namespace\__loadI32($l0 + 728)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 3068)) === 0))) { goto B23; }
$l7 = ($l0 + 472) & 0xFFFFFFFF;
$t5 = namespace\__loadI32($l3 + 1952);
$t6 = namespace\__loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t7 = namespace\__loadI3216U($l3 + 3012);
$t8 = namespace\__loadI328U($l3 + 3049);
$t9 = namespace\__loadF64($l3 + 2960);
$l8 = (F1176::run($l2, $t5, $t6, $t7, $t8, $t9));
$t11 = namespace\__loadF64($l3 + 2808);
$l9 = (F117::run($l2, $l8, $t11));
$l10 = (namespace\__loadI32($l3 + 3028));
$l11 = (namespace\__loadF64($l3 + 2808));
F1178::run(($l6 + 4120) & 0xFFFFFFFF, $l2, $l8, $l3);
$t15 = namespace\__loadF64($l3 + 2824);
$t16 = namespace\__loadI328U($l3 + 3102);
$t17 = namespace\__loadI328U($l3 + 3103);
$l12 = (F1187::run($l2, $l8, 1244936, $l11, $t15, $t16, $t17));
$l13 = (namespace\f353($l11 * (0.66), 5.2, 10.5));
namespace\__storeI328($l6 + 3904, 0);
namespace\__storeI328($l6 + 3504, 0);
namespace\__storeI328($l6 + 3824, 0);
namespace\__storeI328($l6 + 3984, 0);
namespace\__storeI328($l6 + 3664, 0);
namespace\__fill($__bloodpdfEngineM, ($l6 + 4024) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l6 + 4111, 0);
namespace\__storeI64($l6 + 4104, 0);
namespace\__storeI3216($l6 + 4115, 0);
namespace\__storeI64($l6 + 4072, 4607182418800017408);
namespace\__storeI328($l6 + 4117, 0);
namespace\__storeI64($l6 + 4096, 4607182418800017408);
namespace\__storeI64($l6 + 4088, 4607182418800017408);
namespace\__storeI64($l6 + 4080, 0);
namespace\f75(($l6 + 8) & 0xFFFFFFFF, 0, 3, 0, 56, 2767248443);
$l14 = (namespace\__loadI64($l6 + 16));
$l3 = (namespace\__loadI32($l6 + 8));
namespace\__storeI328($l3, 0);
$l15 = $l13 * (0.5);
if (((($l4 & 1) === 0))) { goto B74; }
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l16 = $l13 * (0.14);
namespace\__storeF64($l3 + 16, $l16);
$l17 = $l13;
goto B73;
B74:
$l2 = ($l3 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2, 0);
namespace\__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l17 = $l13 * (0.86);
$l16 = $l15;
$l15 = 0.0;
B73:
namespace\__storeI32($l6 + 4024, $l3);
namespace\__storeI328((($l3 + 168) & 0xFFFFFFFF), 3);
namespace\__storeF64((($l3 + 128) & 0xFFFFFFFF), $l13);
namespace\__storeF64((($l3 + 120) & 0xFFFFFFFF), $l15);
namespace\__storeI328((($l3 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l3 + 72) & 0xFFFFFFFF), $l16);
namespace\__storeF64((($l3 + 64) & 0xFFFFFFFF), $l17);
namespace\__storeI32($l6 + 4105, $l10);
namespace\__storeI328($l6 + 4104, 1);
namespace\__storeI64($l6 + 4040, $l14);
namespace\__storeI64($l6 + 4032, 4);
namespace\__storeI32($l6 + 4028, 0);
F831::run(($l6 + 376) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 3404, $l10);
namespace\__storeI328($l6 + 3411, 3);
namespace\__storeF64($l6 + 3184, $l11);
$l15 = 0.0;
$l3 = (F140::run($l7, ($l6 + 376) & 0xFFFFFFFF));
$l11 = ((\ceil((((($l11 * (0.822265625)) + $l12) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)) - $l13;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B111; }
$l15 = $l11;
if ((($l11 != (0.0)))) { goto B111; }
$l15 = 0.0;
B111:
namespace\__storeF64($l6 + 184, $l15);
namespace\__storeI64($l6 + 176, 0);
namespace\__fill($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, 0, 80);
$l2 = (F145::run(($l0 + 3024) & 0xFFFFFFFF, ($l6 + 176) & 0xFFFFFFFF));
namespace\__storeI64($l6 + 152, 0);
namespace\__storeI64($l6 + 144, 0);
namespace\__storeF64($l6 + 168, $l13);
namespace\__storeF64($l6 + 160, $l13);
namespace\__storeI64($l6 + 120, 0);
namespace\__storeI64($l6 + 128, 0);
namespace\__storeI64($l6 + 136, 0);
F146::run(($l6 + 272) & 0xFFFFFFFF, 13, ($l6 + 144) & 0xFFFFFFFF, $l3, $l2, 0, 0, ($l6 + 120) & 0xFFFFFFFF);
$l14 = (F148::run(($l6 + 272) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l18 = (namespace\__loadI64($l0 + 4112));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B22; }
$l3 = (namespace\__loadI32($l0 + 4104));
$l2 = ($l14 & 0xFFFFFFFF);
$l4 = 0;
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B143; }
namespace\__store24($l6 + 24, 0, $l18, $l3);
namespace\f149(($l6 + 24) & 0xFFFFFFFF, $l18, $l18, 2767248443);
$l3 = (namespace\__loadI32($l6 + 24));
$l18 = (namespace\__loadI64($l6 + 32));
$l19 = (namespace\__loadI64($l6 + 40));
namespace\__store24($l0 + 4104, $l19, $l18, $l3);
$l4 = (int)(($l19 === 0));
B143:
F1402::run(((($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l6 + 3504) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l5 + 16));
$t37 = namespace\__loadI64($l5 + 8);
if (((((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $t37) === 0))) { goto B165; }
$l19 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l6 + 112, $l19);
namespace\__storeI64($l6 + 104, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l6 + 96, (namespace\__loadI64($l5)));
if ((($l19 > 0))) { goto B179; }
if ((($l19 !== -5764607523034234880))) { goto B178; }
B179:
namespace\f73(($l6 + 96) & 0xFFFFFFFF);
B178:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B21; }
if ((($l4 === 0))) { goto B189; }
namespace\__store24($l6 + 24, 0, $l18, $l3);
namespace\f149(($l6 + 24) & 0xFFFFFFFF, $l18, $l18, 2767248443);
$l3 = (namespace\__loadI32($l6 + 24));
$l14 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l6 + 40)), $l14, $l3);
B189:
$l3 = ($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l3 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l3 + 280) & 0xFFFFFFFF))) < 1))) { goto B209; }
namespace\f64($l0);
B209:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 112)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 96)));
B165:
$l11 = 0.0;
$l12 = (($l9 * (0.72)) - $l13) * (0.5);
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B223; }
$l11 = $l12;
if ((($l12 != (0.0)))) { goto B223; }
$l11 = 0.0;
B223:
$l11 = $l13 + $l11;
if ((($l9 < $l11))) { goto B232; }
if ((($l11 != $l11))) { goto B232; }
if ((($l9 == $l11))) { goto B238; }
$l9 = $l11;
goto B232;
B238:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B232:
$l0 = (F1219::run(($l6 + 272) & 0xFFFFFFFF));
namespace\__storeI328($l6 + 24, 8);
namespace\__storeI32($l6 + 32, $l0);
$l15 = $l13 + $l15;
namespace\__storeF64($l6 + 40, $l9);
$l11 = 0.0;
$l12 = $l13 - $l9;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B253; }
$l11 = $l12;
if ((($l12 != (0.0)))) { goto B253; }
$l11 = 0.0;
B253:
F1194::run($l1, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 4120) & 0xFFFFFFFF, $l8, $l15, $l9, $l11, $l13, $l5);
B23:
$__bloodpdfEngineG0 = ($l6 + 4192) & 0xFFFFFFFF;
return;
B22:
namespace\f48(1383624221, 198);
namespace\__trap();
B21:
namespace\f48(1383624221, 204);
namespace\__trap();
B17:
namespace\f48(1383624221, 1);
namespace\__trap();
}
}
