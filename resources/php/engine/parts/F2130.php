<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2130 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l7 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 4294967295;
$t0 = namespace\__loadI64($l0 + 1624);
$l9 = $l2;
if ((!(($l9 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B25; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B25:
$l10 = ($l0 + 1472) & 0xFFFFFFFF;
$l11 = 0;
$t4 = namespace\__loadI64($l0 + 1424);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B36; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B36:
$l12 = (namespace\__loadF64($l3 + 144));
$l13 = (namespace\__loadF64($l3 + 136));
$l14 = (namespace\__loadF64($l3 + 128));
$l15 = (namespace\__loadF64($l3 + 112));
$l16 = (namespace\__loadF64($l3 + 120));
F536::run(($l7 + 72) & 0xFFFFFFFF, $l10, $l8);
$l9 = (namespace\__loadI64($l7 + 88));
namespace\__storeI64($l7 + 888, $l9);
$l17 = (namespace\__loadI64($l7 + 80));
namespace\__storeI64($l7 + 880, $l17);
$l18 = (namespace\__loadI32($l7 + 76));
namespace\__storeI32($l7 + 876, $l18);
$l19 = (namespace\__loadI32($l7 + 72));
namespace\__storeI32($l7 + 872, $l19);
$t17 = namespace\__loadI64($l0 + 264);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B70; }
$l10 = ((namespace\__loadI32($l0 + 256)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI328U($l10 + 3053));
if (($l20)) { goto B74; }
$l21 = 1;
if (((((F1620::run(($l7 + 872) & 0xFFFFFFFF)) & 1) === 0))) { goto B68; }
goto B67;
B74:
F1264::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 872) & 0xFFFFFFFF, $l20, ($l10 + 2312) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l7 + 64));
$l17 = (namespace\__loadI64($l7 + 56));
$l18 = (namespace\__loadI32($l7 + 52));
$l19 = (namespace\__loadI32($l7 + 48));
if ((((namespace\__loadI64($l7 + 888)) > 0))) { goto B69; }
goto B68;
B70:
namespace\f48(1616281702, 6);
namespace\__trap();
B69:
namespace\f64(($l7 + 872) & 0xFFFFFFFF);
B68:
namespace\__storeI64($l7 + 864, $l9);
namespace\__storeI64($l7 + 856, $l17);
namespace\__storeI32($l7 + 852, $l18);
namespace\__storeI32($l7 + 848, $l19);
$t30 = namespace\__loadI328U($l10 + 3055);
$t31 = namespace\__loadF64($l10 + 2848);
F1351::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 848) & 0xFFFFFFFF, $t30, $t31);
$l22 = (namespace\__loadI64($l7 + 40));
namespace\__storeI64($l7 + 520, $l22);
namespace\__storeI64($l7 + 512, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l7 + 504, (namespace\__loadI64($l7 + 24)));
if ((((namespace\__loadI64($l7 + 864)) < 1))) { goto B120; }
namespace\f64(($l7 + 848) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l7 + 520));
B120:
namespace\f65($l7, ($l7 + 504) & 0xFFFFFFFF);
$l21 = 0;
$l9 = (namespace\__loadI64($l7 + 16));
$l17 = (namespace\__loadI64($l7 + 8));
$l18 = (namespace\__loadI32($l7 + 4));
$l19 = (namespace\__loadI32($l7));
if ((($l22 < 1))) { goto B67; }
namespace\f64(($l7 + 504) & 0xFFFFFFFF);
B67:
$l23 = ($l3 + 64) & 0xFFFFFFFF;
$l20 = ($l3 + 32) & 0xFFFFFFFF;
namespace\__storeI32($l7 + 828, $l18);
namespace\__storeI32($l7 + 824, $l19);
namespace\__storeI64($l7 + 840, $l9);
namespace\__storeI64($l7 + 832, $l17);
$l19 = (namespace\__loadI328U((($l10 + 3035) & 0xFFFFFFFF)));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l17) !== 0))) { goto B154; }
$l18 = ((($l7 + 408) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l8 = ((($l7 + 408) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
if ((($l9 < 1))) { goto B159; }
namespace\f64(($l7 + 824) & 0xFFFFFFFF);
B159:
$l15 = (F953::run((int)((($l19 & 255) === 14)), $l10, 0.0, $l15, $l4, $l3, $l20));
namespace\__storeI64($l8 + 24, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l3)));
namespace\__storeI64($l18, (namespace\__loadI64($l20)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l20 + 16)));
namespace\__storeI64($l18 + 24, (namespace\__loadI64($l20 + 24)));
namespace\__storeI64($l7 + 408, (namespace\__loadI64($l23)));
namespace\__storeI64($l7 + 416, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l7 + 424, (namespace\__loadI64($l23 + 16)));
namespace\__storeI64($l7 + 432, (namespace\__loadI64($l23 + 24)));
$l3 = (F1188::run($l0, ($l7 + 408) & 0xFFFFFFFF));
namespace\__storeI64($l7 + 384, 0);
namespace\__storeI64($l7 + 376, 0);
namespace\__storeF64($l7 + 400, $l12 + $l15);
namespace\__storeF64($l7 + 392, $l16);
namespace\__storeI64($l7 + 224, 0);
namespace\__storeI64($l7 + 232, 0);
namespace\__storeI64($l7 + 240, 0);
F146::run(($l7 + 720) & 0xFFFFFFFF, 0, ($l7 + 376) & 0xFFFFFFFF, $l11, $l3, 0, 0, ($l7 + 224) & 0xFFFFFFFF);
$l3 = ($l7 + 720) & 0xFFFFFFFF;
goto B153;
B154:
F1807::run(($l7 + 696) & 0xFFFFFFFF, $l0, $l1, $l11);
$l18 = (namespace\__loadI32($l7 + 712));
$t61 = namespace\__loadI328U($l7 + 716);
if (($l21 & $t61)) { goto B206; }
if (((F1371::run($l1, $l18, ($l7 + 824) & 0xFFFFFFFF)) & 1)) { goto B206; }
if ((($l9 < 1))) { goto B151; }
namespace\f64(($l7 + 824) & 0xFFFFFFFF);
goto B151;
B206:
$l24 = (namespace\__loadF64($l7 + 704));
$l25 = (namespace\__loadF64($l7 + 696));
$l26 = (F1808::run($l10));
namespace\__storeI32($l7 + 692, (namespace\__loadI32($l10 + 3028)));
namespace\__storeI64($l7 + 680, (namespace\__loadI64($l0 + 1904)));
namespace\__storeI64($l7 + 672, (namespace\__loadI64($l0 + 1880)));
namespace\__storeI64($l7 + 664, (namespace\__loadI64($l0 + 1856)));
namespace\__storeI64($l7 + 656, (namespace\__loadI64($l0 + 1832)));
namespace\__storeI64($l7 + 648, (namespace\__loadI64($l0 + 1984)));
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l0 + 1976)));
namespace\__storeI64($l7 + 632, (namespace\__loadI64($l0 + 1968)));
$l21 = ($l0 + 1752) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l10 + 2808));
$t78 = namespace\__loadF64($l10 + 2824);
$t79 = namespace\__loadI328U($l10 + 3102);
$t80 = namespace\__loadI328U($l10 + 3103);
$t81 = namespace\__loadI328U($l10 + 3054);
$l28 = (F127::run($l1, $l21, $l18, ($l7 + 824) & 0xFFFFFFFF, $l27, ($l7 + 692) & 0xFFFFFFFF, $l14, $l13 + $l25, $t78, 0.0, 1, $t79, $t80, $t81));
if ((($l9 < 1))) { goto B249; }
namespace\f64(($l7 + 824) & 0xFFFFFFFF);
B249:
$t84 = namespace\__loadI3216U($l10 + 3012);
$l29 = (F1265::run($l1, $l18, $t84));
$t86 = namespace\__loadI328U($l10 + 3049);
$t87 = namespace\__loadF64($l10 + 2952);
$l13 = (F1347::run($l1, $l18, $t86, $t87));
if (($l29 & 1)) { goto B262; }
if ((($l13 == (0.0)))) { goto B261; }
B262:
F129::run($l21, $l28, $l29, $l13);
B261:
$l9 = $l28;
$l13 = (F132::run($l21, $l9));
$l18 = (namespace\__loadI328U($l10 + 3054));
$l4 = (F953::run((int)((($l19 & 255) === 14)), $l10, ($l18) ? $l13 : $l24, $l15, $l4, $l3, $l20));
if (((((int)(($l13 > ((($l18) ? $l4 : $l15) + (0.01))))) === 0))) { goto B273; }
if ((((namespace\__loadI328U($l10 + 3055)) === 1))) { goto B273; }
F522::run($l21, ($l7 + 632) & 0xFFFFFFFF);
goto B151;
B273:
if ((($l18 === 0))) { goto B287; }
$l14 = 0.0;
$l15 = (((namespace\__loadI328U($l10 + 3054)) === 1)) ? ($l15 - $l24) : (0.0);
$l18 = $l26 & 255;
if ((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 25)) { goto B293; }
if ((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 36)) { goto B297; }
$l14 = (($l4 > $l13)) ? ((($l4 - $l13) * (0.5)) + (0.0)) : (0.0);
goto B293;
B297:
$l14 = (($l4 > $l13)) ? (($l4 - $l13) + (0.0)) : (0.0);
B293:
F686::run($l21, $l9, ($l24 + $l15) - $l25, ($l27 + $l14) - $l25);
goto B286;
B287:
if (((($l26 & 255) === 0))) { goto B286; }
$l15 = (F1288::run($l14, $l15, $l13, $l26));
if ((($l15 == $l14))) { goto B286; }
F686::run($l21, $l9, $l15 - $l14, 0.0);
B286:
$t104 = namespace\__loadI64($l0 + 1624);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t104 ^ \PHP_INT_MIN)))) { goto B152; }
$l18 = ((($l7 + 280) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l29 = ((($l7 + 280) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t107 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F106::run($l21, $l28, $t107);
if (((($l19 & 255) !== 14))) { goto B324; }
if (((((int)(($l4 > $l24))) === 0))) { goto B324; }
$l15 = $l4 - $l24;
$t111 = ((namespace\__loadI328U($l10 + 3058)) + 4294967293) & 0xFFFFFFFF;
if ($t111 === 0) { goto B331; } elseif ($t111 === 1) { goto B330; } else { goto B324; }
B331:
$l15 = $l15 * (0.5);
B330:
if (((((int)(($l15 > (0.0)))) === 0))) { goto B324; }
F686::run($l21, $l9, 0.0, $l15);
B324:
namespace\__storeI64($l29 + 24, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l29 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l29 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l29, (namespace\__loadI64($l3)));
namespace\__storeI64($l18, (namespace\__loadI64($l20)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l20 + 16)));
namespace\__storeI64($l18 + 24, (namespace\__loadI64($l20 + 24)));
namespace\__storeI64($l7 + 280, (namespace\__loadI64($l23)));
namespace\__storeI64($l7 + 288, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l7 + 296, (namespace\__loadI64($l23 + 16)));
namespace\__storeI64($l7 + 304, (namespace\__loadI64($l23 + 24)));
$l3 = (F1188::run($l0, ($l7 + 280) & 0xFFFFFFFF));
namespace\__storeI64($l7 + 256, 0);
namespace\__storeI64($l7 + 248, 0);
namespace\__storeF64($l7 + 272, $l12 + $l4);
namespace\__storeF64($l7 + 264, $l16);
namespace\__storeI64($l7 + 200, 0);
namespace\__storeI64($l7 + 208, 0);
namespace\__storeI64($l7 + 216, 0);
F146::run(($l7 + 528) & 0xFFFFFFFF, 0, ($l7 + 248) & 0xFFFFFFFF, $l11, $l3, $l28, 1, ($l7 + 200) & 0xFFFFFFFF);
$l3 = ($l7 + 528) & 0xFFFFFFFF;
B153:
F868::run($l0, $l3, $l2, $l5);
F959::run($l0, $l1, $l3);
namespace\__copy($__bloodpdfEngineM, ($l7 + 96) & 0xFFFFFFFF, $l3, 104);
namespace\f114($l6, ($l7 + 96) & 0xFFFFFFFF);
$l0 = 1;
goto B150;
B152:
namespace\f48(1616281702, 312);
namespace\__trap();
B151:
$l0 = 0;
B150:
$__bloodpdfEngineG0 = ($l7 + 896) & 0xFFFFFFFF;
return $l0;
}
}
