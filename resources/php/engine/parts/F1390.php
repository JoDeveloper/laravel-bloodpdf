<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1390 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 5264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
namespace\__zero24($l4 + 2608);
namespace\__storeI64($l4 + 2600, 0);
namespace\__storeI64($l4 + 2568, 0);
namespace\__storeI64($l4 + 2576, 0);
namespace\__storeI64($l4 + 2584, 0);
namespace\__storeI64($l4 + 2592, 0);
$t0 = namespace\__loadI64($l1 + 152);
if (((($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B25; }
namespace\__storeI3216($l0 + 2528, 0);
namespace\__storeI64($l0 + 2512, 4637616900656857088);
namespace\__storeI64($l0 + 2504, 4642120500284227584);
namespace\__storeI328($l0, 0);
namespace\__storeI328($l0 + 2530, 0);
namespace\__storeI64($l0 + 2520, 4611686018427387904);
goto B24;
B25:
F1897::run(($l4 + 2600) & 0xFFFFFFFF, $l1, $l2, 1247696);
$l6 = 0;
$l7 = 1098060;
$l8 = 1098060;
$l9 = 0;
$l10 = 0;
if ((((namespace\__loadI328U($l4 + 2600)) === 0))) { goto B43; }
$l10 = (namespace\__loadI64($l4 + 2624));
$l5 = (namespace\__loadI64($l4 + 2616));
$l9 = (namespace\__loadI32($l4 + 2612));
$l8 = (namespace\__loadI32($l4 + 2608));
B43:
namespace\__storeI64($l4 + 5256, $l10);
namespace\__storeI64($l4 + 5248, $l5);
namespace\__storeI32($l4 + 5244, $l9);
namespace\__storeI32($l4 + 5240, $l8);
F1897::run(($l4 + 2568) & 0xFFFFFFFF, $l1, $l2, 1241016);
$l5 = 0;
$l10 = 0;
if ((((namespace\__loadI328U($l4 + 2568)) === 0))) { goto B63; }
$l10 = (namespace\__loadI64($l4 + 2592));
$l5 = (namespace\__loadI64($l4 + 2584));
$l6 = (namespace\__loadI32($l4 + 2580));
$l7 = (namespace\__loadI32($l4 + 2576));
B63:
namespace\__storeI64($l4 + 5232, $l10);
namespace\__storeI64($l4 + 5224, $l5);
namespace\__storeI32($l4 + 5220, $l6);
namespace\__storeI32($l4 + 5216, $l7);
namespace\__storeI64($l4 + 5196, 0);
namespace\__storeI32($l4 + 5192, 1098060);
namespace\__storeI64($l4 + 5204, 0);
namespace\__storeI32($l4 + 5212, 0);
namespace\f192(($l4 + 5240) & 0xFFFFFFFF, ($l4 + 5192) & 0xFFFFFFFF);
namespace\f187(($l4 + 5192) & 0xFFFFFFFF, 1094620, 1, 4114901801);
namespace\f192(($l4 + 5216) & 0xFFFFFFFF, ($l4 + 5192) & 0xFFFFFFFF);
F1741::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 5192) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 5172, 0);
$l5 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l4 + 5184, $l5);
namespace\__storeI64($l4 + 5176, (namespace\__loadI64($l4 + 48)));
namespace\__storeI32($l4 + 5168, (namespace\__loadI32($l4 + 40)));
if ((((namespace\__loadI64($l4 + 5208)) < 1))) { goto B96; }
namespace\f64(($l4 + 5192) & 0xFFFFFFFF);
B96:
if (((((namespace\f322(($l4 + 5168) & 0xFFFFFFFF, 1227680)) & 1) === 0))) { goto B106; }
if ((($l5 < 1))) { goto B105; }
namespace\f64(($l4 + 5168) & 0xFFFFFFFF);
goto B105;
B106:
$l6 = (namespace\f322(($l4 + 5168) & 0xFFFFFFFF, 1227752));
if ((($l5 < 1))) { goto B117; }
namespace\f64(($l4 + 5168) & 0xFFFFFFFF);
B117:
if (($l6 & 1)) { goto B105; }
$l11 = 16.0;
goto B104;
B105:
if (((($l3 & 1) === 0))) { goto B128; }
F1393::run(($l4 + 2672) & 0xFFFFFFFF, $l1, 0.0, 0.0);
goto B127;
B128:
F291::run(($l4 + 2672) & 0xFFFFFFFF);
B127:
$l11 = (F1742::run($l1, $l2, ($l4 + 2672) & 0xFFFFFFFF, $l3));
if (((($l3 & 1) === 0))) { goto B140; }
$t28 = namespace\__loadI64($l1 + 248);
$l5 = (\is_int($v64 = $t28 + 1) ? $v64 : namespace\__add64($t28, 1));
$l6 = 4294967272;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B139; }
$t30 = namespace\__loadI32($l1 + 240);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
if (((((F1983::run(($t30 + $l6) & 0xFFFFFFFF)) & 1) === 0))) { continue 1; }
goto B138;
}
B140:
F319::run(($l4 + 2672) & 0xFFFFFFFF);
goto B104;
B139:
$l6 = 1;
if (((((F1983::run(($l1 + 192) & 0xFFFFFFFF)) & 1) === 0))) { goto B103; }
B138:
F319::run(($l4 + 2672) & 0xFFFFFFFF);
B104:
$l6 = 0;
goto B102;
B103:
namespace\__copy($__bloodpdfEngineM, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 2672) & 0xFFFFFFFF, 2496);
B102:
$l12 = (namespace\__loadF64($l1 + 264));
F1984::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 5240) & 0xFFFFFFFF, $l11, $l12);
$l13 = (namespace\__loadI64($l4 + 32));
$l5 = (namespace\__loadI64($l4 + 24));
if ((((namespace\__loadI64($l4 + 5256)) < 1))) { goto B181; }
namespace\f64(($l4 + 5240) & 0xFFFFFFFF);
B181:
F1984::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 5216) & 0xFFFFFFFF, $l11, $l12);
$l14 = (namespace\__loadI64($l4 + 16));
$l10 = (namespace\__loadI64($l4 + 8));
if ((((namespace\__loadI64($l4 + 5232)) < 1))) { goto B192; }
namespace\f64(($l4 + 5216) & 0xFFFFFFFF);
B192:
F1985::run(($l4 + 2632) & 0xFFFFFFFF, $l1, $l2);
$l2 = (int)(($l10 !== 0));
$l7 = (int)(($l5 !== 0));
$l11 = \unpack('e', \pack('q', $l14))[1];
$l1 = (namespace\__loadI328U($l4 + 2632));
$l15 = \unpack('e', \pack('q', $l13))[1];
$l12 = $l15;
if ((($l5 === 1))) { goto B211; }
$l12 = 225.0;
if (((($l1 & 255) === 0))) { goto B211; }
if ((($l10 !== 1))) { goto B211; }
$t48 = namespace\__loadF64($l4 + 2656);
$t49 = namespace\__loadF64($l4 + 2664);
$l12 = (namespace\__fdiv($t48, $t49)) * $l11;
goto B210;
B211:
if ((($l10 === 1))) { goto B210; }
if (((($l1 & 255) === 0))) { goto B209; }
$t52 = namespace\__loadF64($l4 + 2664);
$t53 = namespace\__loadF64($l4 + 2656);
$l11 = namespace\__fdiv($t52, $t53);
if ((($l5 !== 1))) { goto B231; }
$l11 = $l11 * $l15;
goto B210;
B231:
$l11 = $l11 * (225.0);
B210:
if ((($l5 === 0))) { goto B239; }
if ((($l10 !== 0))) { goto B208; }
B239:
if (((($l1 & 255) === 0))) { goto B207; }
$t58 = namespace\__loadF64($l4 + 2656);
$t59 = namespace\__loadF64($l4 + 2664);
$l15 = namespace\__fdiv($t58, $t59);
goto B206;
B209:
$l11 = 112.5;
if ((($l5 === 0))) { goto B207; }
if ((($l10 === 0))) { goto B207; }
B208:
$l15 = (($l11 > (0.0))) ? (namespace\__fdiv($l12, $l11)) : (1.0);
goto B206;
B207:
$l15 = 0.0;
if (($l3 & 1)) { goto B206; }
$l15 = (($l11 > (0.0))) ? (namespace\__fdiv($l12, $l11)) : (2.0);
B206:
namespace\__storeI328($l0 + 2529, $l2);
namespace\__storeI328($l0 + 2528, $l7);
namespace\__storeF64($l0 + 2512, $l11);
namespace\__storeF64($l0 + 2504, $l12);
namespace\__storeI328($l0 + 2530, $l1);
namespace\__storeF64($l0 + 2520, $l15);
namespace\__storeI328($l0, $l6);
namespace\__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l4 + 65) & 0xFFFFFFFF, 2503);
B24:
$__bloodpdfEngineG0 = ($l4 + 5264) & 0xFFFFFFFF;
}
}
