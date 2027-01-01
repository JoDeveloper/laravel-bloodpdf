<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2128 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 4192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l0 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B16; }
$l3 = ((namespace\__loadI32($l0 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 3068)) === 0))) { goto B22; }
$t5 = namespace\__loadI32($l3 + 1952);
$t6 = namespace\__loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t7 = namespace\__loadI3216U($l3 + 3012);
$t8 = namespace\__loadI328U($l3 + 3049);
$t9 = namespace\__loadF64($l3 + 2960);
$l7 = (F1173::run($l2, $t5, $t6, $t7, $t8, $t9));
$t11 = namespace\__loadF64($l3 + 2808);
$l8 = (F116::run($l2, $l7, $t11));
$l9 = (namespace\__loadI32($l3 + 3028));
$l10 = (namespace\__loadF64($l3 + 2808));
F1175::run(($l6 + 4120) & 0xFFFFFFFF, $l2, $l7, $l3);
$t15 = namespace\__loadF64($l3 + 2824);
$t16 = namespace\__loadI328U($l3 + 3102);
$t17 = namespace\__loadI328U($l3 + 3103);
$l11 = (F1184::run($l2, $l7, 1244232, $l10, $t15, $t16, $t17));
$l12 = (namespace\f372($l10 * (0.66), 5.2, 10.5));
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
$l13 = (namespace\__loadI64($l6 + 16));
$l3 = (namespace\__loadI32($l6 + 8));
namespace\__storeI328($l3, 0);
$l14 = $l12 * (0.5);
if (((($l4 & 1) === 0))) { goto B72; }
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l15 = $l12 * (0.14);
namespace\__storeF64($l3 + 16, $l15);
$l16 = $l12;
goto B71;
B72:
$l2 = ($l3 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2, 0);
namespace\__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l16 = $l12 * (0.86);
$l15 = $l14;
$l14 = 0.0;
B71:
namespace\__storeI32($l6 + 4024, $l3);
namespace\__storeI328((($l3 + 168) & 0xFFFFFFFF), 3);
namespace\__storeF64((($l3 + 128) & 0xFFFFFFFF), $l12);
namespace\__storeF64((($l3 + 120) & 0xFFFFFFFF), $l14);
namespace\__storeI328((($l3 + 112) & 0xFFFFFFFF), 1);
namespace\__storeF64((($l3 + 72) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l3 + 64) & 0xFFFFFFFF), $l16);
namespace\__storeI32($l6 + 4105, $l9);
namespace\__storeI328($l6 + 4104, 1);
namespace\__storeI64($l6 + 4040, $l13);
namespace\__storeI64($l6 + 4032, 4);
namespace\__storeI32($l6 + 4028, 0);
F842::run(($l6 + 376) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 3404, $l9);
namespace\__storeI328($l6 + 3411, 3);
namespace\__storeF64($l6 + 3184, $l10);
$l14 = 0.0;
$l3 = (F139::run($l0, ($l6 + 376) & 0xFFFFFFFF));
$l10 = ((\ceil((((($l10 * (0.822265625)) + $l11) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)) - $l12;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B109; }
$l14 = $l10;
if ((($l10 != (0.0)))) { goto B109; }
$l14 = 0.0;
B109:
namespace\__storeF64($l6 + 184, $l14);
namespace\__storeI64($l6 + 176, 0);
namespace\__fill($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, 0, 80);
$l2 = (F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l6 + 176) & 0xFFFFFFFF));
namespace\__storeI64($l6 + 152, 0);
namespace\__storeI64($l6 + 144, 0);
namespace\__storeF64($l6 + 168, $l12);
namespace\__storeF64($l6 + 160, $l12);
namespace\__storeI64($l6 + 120, 0);
namespace\__storeI64($l6 + 128, 0);
namespace\__storeI64($l6 + 136, 0);
F145::run(($l6 + 272) & 0xFFFFFFFF, 13, ($l6 + 144) & 0xFFFFFFFF, $l3, $l2, 0, 0, ($l6 + 120) & 0xFFFFFFFF);
$l13 = (F147::run(($l6 + 272) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF));
$l17 = (namespace\__loadI64($l0 + 3088));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B21; }
$l3 = (namespace\__loadI32($l0 + 3080));
$l2 = ($l13 & 0xFFFFFFFF);
$l4 = 0;
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B141; }
namespace\__store24($l6 + 24, 0, $l17, $l3);
namespace\f148(($l6 + 24) & 0xFFFFFFFF, $l17, $l17, 2767248443);
$l3 = (namespace\__loadI32($l6 + 24));
$l17 = (namespace\__loadI64($l6 + 32));
$l18 = (namespace\__loadI64($l6 + 40));
namespace\__store24($l0 + 3080, $l18, $l17, $l3);
$l4 = (int)(($l18 === 0));
B141:
F1397::run(((($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l6 + 3504) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l5 + 16));
$t37 = namespace\__loadI64($l5 + 8);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t37) === 0))) { goto B163; }
$l18 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l6 + 112, $l18);
namespace\__storeI64($l6 + 104, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l6 + 96, (namespace\__loadI64($l5)));
if ((($l18 > 0))) { goto B177; }
if ((($l18 !== -5764607523034234880))) { goto B176; }
B177:
namespace\f73(($l6 + 96) & 0xFFFFFFFF);
B176:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B20; }
if ((($l4 === 0))) { goto B187; }
namespace\__store24($l6 + 24, 0, $l17, $l3);
namespace\f148(($l6 + 24) & 0xFFFFFFFF, $l17, $l17, 2767248443);
$l3 = (namespace\__loadI32($l6 + 24));
$l13 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l6 + 40)), $l13, $l3);
B187:
$l3 = ($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l3 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l3 + 280) & 0xFFFFFFFF))) < 1))) { goto B207; }
namespace\f64($l0);
B207:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 112)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 96)));
B163:
$l10 = 0.0;
$l11 = (($l8 * (0.72)) - $l12) * (0.5);
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B221; }
$l10 = $l11;
if ((($l11 != (0.0)))) { goto B221; }
$l10 = 0.0;
B221:
$l10 = $l12 + $l10;
if ((($l8 < $l10))) { goto B230; }
if ((($l10 != $l10))) { goto B230; }
if ((($l8 == $l10))) { goto B236; }
$l8 = $l10;
goto B230;
B236:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l8))[1]))))[1];
B230:
$l0 = (F1215::run(($l6 + 272) & 0xFFFFFFFF));
namespace\__storeI328($l6 + 24, 8);
namespace\__storeI32($l6 + 32, $l0);
$l14 = $l12 + $l14;
namespace\__storeF64($l6 + 40, $l8);
$l10 = 0.0;
$l11 = $l12 - $l8;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B251; }
$l10 = $l11;
if ((($l11 != (0.0)))) { goto B251; }
$l10 = 0.0;
B251:
F1191::run($l1, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 4120) & 0xFFFFFFFF, $l7, $l14, $l8, $l10, $l12, $l5);
B22:
$__bloodpdfEngineG0 = ($l6 + 4192) & 0xFFFFFFFF;
return;
B21:
namespace\f48(1383624221, 198);
namespace\__trap();
B20:
namespace\f48(1383624221, 204);
namespace\__trap();
B16:
namespace\f48(1383624221, 1);
namespace\__trap();
}
}
