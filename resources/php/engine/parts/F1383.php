<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1383 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 5936) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__fill($__bloodpdfEngineM, ($l10 + 5488) & 0xFFFFFFFF, 0, 288);
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$l12 = ($l1 + 3224) & 0xFFFFFFFF;
$l13 = (F334::run($l12, $l3));
if (((($l13 & 255) !== 1))) { goto B17; }
$l14 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t2 = namespace\__loadI64($l1 + 4408);
$l13 = (\is_int($v64 = $t2 + 1) ? $v64 : namespace\__add64($t2, 1));
$l15 = ((namespace\__loadI32($l1 + 4400)) + 72) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 === 0))) { goto B17; }
$l16 = (namespace\__loadI32($l15));
$l17 = ($l15 + 96) & 0xFFFFFFFF;
$l15 = $l17;
if ((($l16 !== $l14))) { continue 1; }
break;
}
namespace\__storeI64($l10 + 5912, 0);
namespace\__storeI64($l10 + 5920, 0);
namespace\__storeI64($l10 + 5928, 0);
$l15 = ($l17 + 4294967128) & 0xFFFFFFFF;
$t7 = namespace\__loadI32($l15 + 80);
$l4 = ((float)$t7) * (0.75);
namespace\__storeF64($l10 + 2640, $l4);
$t8 = namespace\__loadI32($l15 + 76);
$l18 = ((float)$t8) * (0.75);
namespace\__storeF64($l10 + 2632, $l18);
$l15 = $l9 & 1;
namespace\__storeF64($l10 + 2624, ($l15) ? (0.0) : ($l8 - $l4));
namespace\__storeF64($l10 + 2616, ($l15) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
F1384::run(($l10 + 5912) & 0xFFFFFFFF, $l14, ($l10 + 2616) & 0xFFFFFFFF);
namespace\__storeF64($l0 + 40, $l4);
namespace\__storeF64($l0 + 32, $l18);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l10 + 5928)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l10 + 5920)));
namespace\__storeI64($l11, (namespace\__loadI64($l10 + 5912)));
goto B16;
B17:
F1385::run(($l10 + 5800) & 0xFFFFFFFF, $l1, $l3, 1);
if ((((namespace\__loadI328U($l10 + 5800)) === 0))) { goto B70; }
$t15 = (namespace\__loadI328U($l10 + 5808));
if ($t15 === 0) { goto B68; } elseif ($t15 === 1) { goto B67; } else { goto B69; }
B70:
namespace\__storeI328($l0, 0);
goto B16;
B69:
F256::run(($l10 + 5808) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
goto B16;
B68:
$l14 = (namespace\__loadI32($l10 + 5896));
$l17 = (namespace\__loadI32($l10 + 5892));
$l15 = (namespace\__loadI32($l10 + 5888));
$l16 = ($l10 + 5816) & 0xFFFFFFFF;
$l13 = (F334::run($l12, $l3));
if (((($l13 & 255) !== 1))) { goto B93; }
F336::run($l16);
$l15 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B92;
B93:
if (((F688::run($l1, $l16)) & 1)) { goto B102; }
F327::run(($l1 + 4664) & 0xFFFFFFFF, 1060413, 0, 49, 0);
namespace\__storeI328($l0, 0);
goto B16;
B102:
$l13 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l10 + 16, $l13);
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l3)));
if ((($l13 > 0))) { goto B118; }
if ((($l13 !== -5764607523034234880))) { goto B117; }
B118:
namespace\f115($l10);
$l13 = (namespace\__loadI64($l10 + 16));
B117:
$t29 = namespace\__loadI32($l10);
$t30 = namespace\__loadI32($l10 + 4);
$t31 = namespace\__loadI64($l10 + 8);
F338::run($l12, $t29, $t30, $t31, $l13, $l15);
B92:
namespace\__zero24($l10 + 2648);
$l4 = ((float)$l14) * (0.75);
namespace\__storeF64($l10 + 2576, $l4);
$l18 = ((float)$l17) * (0.75);
namespace\__storeF64($l10 + 2568, $l18);
$l16 = $l9 & 1;
namespace\__storeF64($l10 + 2560, ($l16) ? (0.0) : ($l8 - $l4));
namespace\__storeF64($l10 + 2552, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
F1384::run(($l10 + 2648) & 0xFFFFFFFF, $l15, ($l10 + 2552) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 40, $l4);
namespace\__storeF64($l0 + 32, $l18);
namespace\__storeI64($l11, (namespace\__loadI64($l10 + 2648)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l10 + 2656)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l10 + 2664)));
goto B16;
B67:
namespace\__storeI64($l10 + 5792, (namespace\__loadI64($l10 + 5832)));
namespace\__storeI64($l10 + 5784, (namespace\__loadI64($l10 + 5824)));
namespace\__storeI64($l10 + 5776, (namespace\__loadI64($l10 + 5816)));
F1386::run(($l10 + 5488) & 0xFFFFFFFF, ($l10 + 5776) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 5792)) < 1))) { goto B162; }
namespace\f64(($l10 + 5776) & 0xFFFFFFFF);
B162:
namespace\__copy($__bloodpdfEngineM, ($l10 + 5208) & 0xFFFFFFFF, ($l10 + 5488) & 0xFFFFFFFF, 280);
$l13 = (namespace\__loadI64($l10 + 5768));
if (((($l13 & 255) !== 1))) { goto B169; }
$l15 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1387::run(($l10 + 2672) & 0xFFFFFFFF, ($l10 + 5208) & 0xFFFFFFFF, $l15, 1);
$l18 = $l4;
if ((((namespace\__loadI328U($l10 + 5200)) === 0))) { goto B177; }
$l18 = $l4;
$l19 = (namespace\__loadF64($l10 + 5176));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B177; }
$l18 = $l19;
B177:
if ((((namespace\__loadI328U($l10 + 5201)) !== 1))) { goto B188; }
$l19 = (namespace\__loadF64($l10 + 5184));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B188; }
$l4 = $l19;
B188:
namespace\__storeF64($l10 + 2608, $l4);
namespace\__storeF64($l10 + 2600, $l18);
$l16 = $l9 & 1;
namespace\__storeF64($l10 + 2592, ($l16) ? (0.0) : ($l8 - $l4));
namespace\__storeF64($l10 + 2584, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
namespace\__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, ($l10 + 2672) & 0xFFFFFFFF, 2504);
namespace\__storeI328($l10 + 2672, 0);
F1388::run(($l10 + 2672) & 0xFFFFFFFF);
F1389::run(($l10 + 24) & 0xFFFFFFFF, $l1, $l2, ($l10 + 5208) & 0xFFFFFFFF, $l15, ($l10 + 2584) & 0xFFFFFFFF, $l5, ($l10 + 48) & 0xFFFFFFFF);
F382::run(($l10 + 5208) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 40, $l4);
namespace\__storeF64($l0 + 32, $l18);
namespace\__storeI64($l11, (namespace\__loadI64($l10 + 24)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l10 + 32)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l10 + 40)));
goto B16;
B169:
F382::run(($l10 + 5208) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
B16:
$__bloodpdfEngineG0 = ($l10 + 5936) & 0xFFFFFFFF;
}
}
