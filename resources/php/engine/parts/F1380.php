<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1380 {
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
$l10 = ($__bloodpdfEngineG0 - 3888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__fill($__bloodpdfEngineM, ($l10 + 3440) & 0xFFFFFFFF, 0, 288);
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$l12 = ($l1 + 2176) & 0xFFFFFFFF;
$l13 = (F378::run($l12, $l3));
if (((($l13 & 255) !== 1))) { goto B17; }
$l14 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t2 = namespace\__loadI64($l1 + 3136);
$l13 = (\is_int($v64 = $t2 + 1) ? $v64 : namespace\__add64($t2, 1));
$l15 = ((namespace\__loadI32($l1 + 3128)) + 72) & 0xFFFFFFFF;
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
namespace\__storeI64($l10 + 3864, 0);
namespace\__storeI64($l10 + 3872, 0);
namespace\__storeI64($l10 + 3880, 0);
$l15 = ($l17 + 4294967128) & 0xFFFFFFFF;
$t7 = namespace\__loadI32($l15 + 80);
$l4 = ((float)$t7) * (0.75);
namespace\__storeF64($l10 + 1616, $l4);
$t8 = namespace\__loadI32($l15 + 76);
$l18 = ((float)$t8) * (0.75);
namespace\__storeF64($l10 + 1608, $l18);
$l15 = $l9 & 1;
namespace\__storeF64($l10 + 1600, ($l15) ? (0.0) : ($l8 - $l4));
namespace\__storeF64($l10 + 1592, ($l15) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
F1381::run(($l10 + 3864) & 0xFFFFFFFF, $l14, ($l10 + 1592) & 0xFFFFFFFF);
namespace\__storeF64($l0 + 40, $l4);
namespace\__storeF64($l0 + 32, $l18);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l10 + 3880)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l10 + 3872)));
namespace\__storeI64($l11, (namespace\__loadI64($l10 + 3864)));
goto B16;
B17:
F1382::run(($l10 + 3752) & 0xFFFFFFFF, $l1, $l3, 1);
if ((((namespace\__loadI328U($l10 + 3752)) === 0))) { goto B70; }
$t15 = (namespace\__loadI328U($l10 + 3760));
if ($t15 === 0) { goto B68; } elseif ($t15 === 1) { goto B67; } else { goto B69; }
B70:
namespace\__storeI328($l0, 0);
goto B16;
B69:
F286::run(($l10 + 3760) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
goto B16;
B68:
$t16 = namespace\__loadI32($l10 + 3848);
$l18 = ((float)$t16) * (0.75);
$t17 = namespace\__loadI32($l10 + 3844);
$l4 = ((float)$t17) * (0.75);
$l15 = (namespace\__loadI32($l10 + 3840));
$l16 = ($l10 + 3768) & 0xFFFFFFFF;
$l13 = (F378::run($l12, $l3));
if (((($l13 & 255) !== 1))) { goto B93; }
F1383::run($l16);
$l15 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B92;
B93:
$l13 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l10 + 16, $l13);
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l3)));
if ((($l13 > 0))) { goto B110; }
if ((($l13 !== -5764607523034234880))) { goto B109; }
B110:
namespace\f73($l10);
$l13 = (namespace\__loadI64($l10 + 16));
B109:
$t27 = namespace\__loadI32($l10);
$t28 = namespace\__loadI32($l10 + 4);
$t29 = namespace\__loadI64($l10 + 8);
F381::run($l12, $t27, $t28, $t29, $l13, $l15);
F621::run(($l1 + 3128) & 0xFFFFFFFF, $l16);
B92:
namespace\__zero24($l10 + 1624);
namespace\__storeF64($l10 + 1552, $l18);
namespace\__storeF64($l10 + 1544, $l4);
$l16 = $l9 & 1;
namespace\__storeF64($l10 + 1536, ($l16) ? (0.0) : ($l8 - $l18));
namespace\__storeF64($l10 + 1528, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l4 + (5.25)))));
F1381::run(($l10 + 1624) & 0xFFFFFFFF, $l15, ($l10 + 1528) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 40, $l18);
namespace\__storeF64($l0 + 32, $l4);
namespace\__storeI64($l11, (namespace\__loadI64($l10 + 1624)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l10 + 1632)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l10 + 1640)));
goto B16;
B67:
namespace\__storeI64($l10 + 3744, (namespace\__loadI64($l10 + 3784)));
namespace\__storeI64($l10 + 3736, (namespace\__loadI64($l10 + 3776)));
namespace\__storeI64($l10 + 3728, (namespace\__loadI64($l10 + 3768)));
F1384::run(($l10 + 3440) & 0xFFFFFFFF, ($l10 + 3728) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l10 + 3744)) < 1))) { goto B153; }
namespace\f64(($l10 + 3728) & 0xFFFFFFFF);
B153:
namespace\__copy($__bloodpdfEngineM, ($l10 + 3160) & 0xFFFFFFFF, ($l10 + 3440) & 0xFFFFFFFF, 280);
$l13 = (namespace\__loadI64($l10 + 3720));
if (((($l13 & 255) !== 1))) { goto B160; }
$l15 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1385::run(($l10 + 1648) & 0xFFFFFFFF, ($l10 + 3160) & 0xFFFFFFFF, $l15, 1);
$l18 = $l4;
if ((((namespace\__loadI328U($l10 + 3152)) === 0))) { goto B168; }
$l18 = $l4;
$l19 = (namespace\__loadF64($l10 + 3128));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B168; }
$l18 = $l19;
B168:
if ((((namespace\__loadI328U($l10 + 3153)) !== 1))) { goto B179; }
$l19 = (namespace\__loadF64($l10 + 3136));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B179; }
$l4 = $l19;
B179:
namespace\__storeF64($l10 + 1584, $l4);
namespace\__storeF64($l10 + 1576, $l18);
$l16 = $l9 & 1;
namespace\__storeF64($l10 + 1568, ($l16) ? (0.0) : ($l8 - $l4));
namespace\__storeF64($l10 + 1560, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
namespace\__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, ($l10 + 1648) & 0xFFFFFFFF, 1480);
namespace\__storeI328($l10 + 1648, 0);
F1386::run(($l10 + 1648) & 0xFFFFFFFF);
F1387::run(($l10 + 24) & 0xFFFFFFFF, $l1, $l2, ($l10 + 3160) & 0xFFFFFFFF, $l15, ($l10 + 1560) & 0xFFFFFFFF, $l5, ($l10 + 48) & 0xFFFFFFFF);
F337::run(($l10 + 3160) & 0xFFFFFFFF);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 40, $l4);
namespace\__storeF64($l0 + 32, $l18);
namespace\__storeI64($l11, (namespace\__loadI64($l10 + 24)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l10 + 32)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l10 + 40)));
goto B16;
B160:
F337::run(($l10 + 3160) & 0xFFFFFFFF);
namespace\__storeI328($l0, 0);
B16:
$__bloodpdfEngineG0 = ($l10 + 3888) & 0xFFFFFFFF;
}
}
