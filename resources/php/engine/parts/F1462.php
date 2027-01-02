<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$t0 = namespace\__loadI64($l1 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B17; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B17:
$t4 = namespace\__loadI64($l1 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B27; }
$l8 = ((namespace\__loadI32($l1 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l7 + 288) & 0xFFFFFFFF, $l8, $l4);
F139::run(($l7 + 256) & 0xFFFFFFFF, $l8);
F561::run(($l7 + 224) & 0xFFFFFFFF, $l8, $l4);
$l9 = (namespace\__loadF64($l7 + 296));
$l10 = (namespace\__loadF64($l7 + 312));
$l11 = (namespace\__loadF64($l7 + 264));
$l12 = (namespace\__loadF64($l7 + 280));
$l13 = (namespace\__loadF64($l7 + 232));
$l14 = (namespace\__loadF64($l7 + 248));
F1705::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l8, ($l8 + 1472) & 0xFFFFFFFF, $l4, $l9, $l10, $l11, $l12, $l13, $l14);
$l15 = $l11 + ($l12 + ($l10 + $l9));
if ((((namespace\__loadI64($l7 + 16)) !== 1))) { goto B50; }
$t15 = namespace\__loadI64($l7 + 24);
$l16 = \unpack('e', \pack('q', $t15))[1];
goto B25;
B50:
if (((((int)(((namespace\__loadF64($l8 + 2952)) > (0.001)))) === 0))) { goto B26; }
namespace\f562($l7, ($l8 + 1496) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7)) !== 1))) { goto B26; }
$t20 = namespace\__loadI64($l7 + 8);
$l16 = (F1745::run($l8, \unpack('e', \pack('q', $t20))[1], $l5, ($l7 + 288) & 0xFFFFFFFF, ($l7 + 256) & 0xFFFFFFFF));
goto B25;
B27:
namespace\f48(256447900, 6);
namespace\__trap();
B26:
F977::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l17 = 0.0;
$l18 = 0.0;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B76; }
$l18 = $l14;
if ((($l14 != (0.0)))) { goto B76; }
$l18 = 0.0;
B76:
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B84; }
$l17 = $l13;
if ((($l13 != (0.0)))) { goto B84; }
$l17 = 0.0;
B84:
$l16 = 0.0;
$t26 = namespace\__loadF64($l7 + 176);
$l18 = $l18 + $l17;
$l17 = $t26 - $l18;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B93; }
$l16 = $l17;
if ((($l17 != (0.0)))) { goto B93; }
$l16 = 0.0;
B93:
$l19 = $l14 + $l13;
$l17 = $l16;
$l18 = (namespace\__loadF64($l7 + 184)) - $l18;
if ((($l16 > $l18))) { goto B106; }
$l17 = $l16;
if ((($l18 != $l18))) { goto B106; }
if ((($l16 == $l18))) { goto B114; }
$l17 = $l18;
goto B106;
B114:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B106:
$l18 = 1.0;
$l19 = $l4 - $l19;
if ((($l19 < (1.0)))) { goto B123; }
if ((($l19 != $l19))) { goto B123; }
$l18 = $l19;
if ((($l19 != (1.0)))) { goto B123; }
$l18 = 1.0;
B123:
$l20 = (int)(($l17 > ($l15 + (0.001))));
if ((($l16 > $l18))) { goto B135; }
if ((($l16 == $l18))) { goto B138; }
$l16 = $l18;
goto B135;
B138:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B135:
$l18 = ($l20) ? (0.05) : (0.0);
if ((($l17 < $l16))) { goto B147; }
if ((($l16 != $l16))) { goto B147; }
if ((($l17 == $l16))) { goto B152; }
$l17 = $l16;
goto B147;
B152:
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
B147:
$l16 = 0.0;
$l17 = ($l18 + $l17) - $l15;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B25; }
$l16 = $l17;
if ((($l17 != (0.0)))) { goto B25; }
$l16 = 0.0;
B25:
$t43 = F1156::run($l1, $l2, $l3, $l8, $l16, $l4, $l9, $l10, $l11, $l12, $l13, $l14);
F508::run(($l7 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 1, $l15 + $t43);
$t44 = namespace\__loadI32($l7 + 152);
F537::run(($l7 + 32) & 0xFFFFFFFF, $t44, ($l1 + 3024) & 0xFFFFFFFF);
$l4 = (namespace\__loadF64($l7 + 40));
$l16 = (namespace\__loadF64($l7 + 80));
$l13 = (namespace\__loadF64($l7 + 56));
$l14 = (namespace\__loadF64($l7 + 48));
$l9 = (namespace\__loadF64($l7 + 88));
$l10 = (namespace\__loadF64($l7 + 32));
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 64) & 0xFFFFFFFF, 112);
namespace\__storeF64($l0 + 152, $l14 + ($l9 + $l10));
namespace\__storeF64($l0 + 144, $l4 + ($l16 + $l13));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l7 + 48)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l7 + 32)));
$__bloodpdfEngineG0 = ($l7 + 320) & 0xFFFFFFFF;
}
}
