<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1806 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l4 <= (0.0)))) { goto B26; }
$t1 = namespace\__loadI64($l0 + 264);
$l6 = (namespace\__loadI32($l2 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B29; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 28) === 4))) { goto B26; }
$l7 = $l4;
$t7 = (($l3 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t7 === 0) { goto B42; } elseif ($t7 === 1) { goto B40; } else { goto B41; }
B42:
$l7 = $l4 * (0.5);
goto B40;
B41:
$l7 = 0.0;
B40:
$t8 = namespace\__loadI64($l0 + 2136);
$l3 = (namespace\__loadI32($l2 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B51; }
$l8 = 0.0;
$t11 = namespace\__loadF64($l2 + 24);
$l9 = $l4 + $t11;
$l3 = ((namespace\__loadI32($l0 + 2128)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadF64($l3 + 64));
$t14 = namespace\__loadF64($l3 + 80);
$l11 = ($l9 - $l10) - $t14;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B58; }
$l8 = $l11;
if ((($l11 != (0.0)))) { goto B58; }
$l8 = 0.0;
B58:
$l11 = (namespace\__loadF64($l2 + 8));
$l12 = (namespace\__loadI64($l2 + 40));
if (((((int)(($l12 === 0))) === 0))) { goto B77; }
$l3 = 1298688;
goto B76;
B77:
$l3 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B76; }
namespace\__store24($l5 + 40, 0, $l12, $l3);
namespace\f474(($l5 + 40) & 0xFFFFFFFF, $l12, $l12, 3825989153);
$l3 = (namespace\__loadI32($l5 + 40));
$l13 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l2 + 32, (namespace\__loadI64($l5 + 56)), $l13, $l3);
B76:
$l14 = $l10 + $l11;
$l15 = $l4 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B120; }
$t27 = namespace\__loadI64($l0 + 264);
$l6 = (namespace\__loadI32((($l3 + 84) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t27 ^ \PHP_INT_MIN)))) { goto B123; }
$l6 = ((namespace\__loadI32($l0 + 256)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((($l6 + 3036) & 0xFFFFFFFF))) & 6) !== 2))) { goto B123; }
$l16 = (namespace\__loadI328U((($l6 + 1368) & 0xFFFFFFFF)));
if ((($l16 === 2))) { goto B116; }
if ((($l16 !== 3))) { goto B138; }
if ((((namespace\__loadF64((($l6 + 1360) & 0xFFFFFFFF))) != (0.0)))) { goto B116; }
B138:
$l17 = 1;
$l18 = ($l6 + 1416) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l18));
if ((($l19 === 2))) { goto B146; }
if ((($l19 !== 3))) { goto B152; }
if ((((namespace\__loadF64((($l6 + 1408) & 0xFFFFFFFF))) != (0.0)))) { goto B146; }
B152:
$l19 = (namespace\__loadI328U((($l6 + 1488) & 0xFFFFFFFF)));
if ((($l19 === 2))) { goto B146; }
if ((($l19 !== 3))) { goto B163; }
if ((((namespace\__loadF64((($l6 + 1480) & 0xFFFFFFFF))) != (0.0)))) { goto B146; }
B163:
$l19 = (namespace\__loadI328U((($l6 + 1560) & 0xFFFFFFFF)));
if ((($l19 === 2))) { goto B146; }
if ((($l19 !== 3))) { goto B174; }
if ((((namespace\__loadF64((($l6 + 1552) & 0xFFFFFFFF))) != (0.0)))) { goto B146; }
B174:
$l19 = (namespace\__loadI328U((($l6 + 1584) & 0xFFFFFFFF)));
if ((($l19 === 2))) { goto B146; }
$t55 = namespace\__loadF64((($l6 + 1576) & 0xFFFFFFFF));
$l17 = ((int)(($l19 === 3))) & ((int)(($t55 != (0.0))));
B146:
if (($l16)) { goto B117; }
if (((namespace\__loadI328U($l18)))) { goto B117; }
if ((($l17 === 0))) { goto B193; }
$t60 = namespace\__loadI64($l0 + 2136);
$l16 = (namespace\__loadI32((($l3 + 88) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN)))) { goto B119; }
$l16 = ((namespace\__loadI32($l0 + 2128)) + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l16 + 32));
$l20 = (namespace\__loadF64($l16 + 48));
$l21 = (namespace\__loadF64($l16 + 64));
$l22 = (namespace\__loadF64($l16 + 80));
$l10 = (($l11 + $l20) + $l21) + $l22;
if ((((namespace\__loadI328U((($l6 + 1488) & 0xFFFFFFFF))) === 0))) { goto B214; }
namespace\f508(($l5 + 24) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l5 + 24)) !== 1))) { goto B213; }
$t72 = namespace\__loadI328U((($l6 + 3037) & 0xFFFFFFFF));
$t73 = namespace\__loadI64($l5 + 32);
$t74 = F1188::run($t72, \unpack('e', \pack('q', $t73))[1], $l11, $l20, $l21, $l22);
$t75 = F1113::run($l6, $t74, $l8, $l11, $l20, $l21, $l22);
$l10 = $l10 + $t75;
$l23 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF)));
goto B212;
B214:
$l23 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF)));
$l24 = $l23 - $l10;
if (((((int)(($l24 >= (0.0)))) === 0))) { goto B232; }
if ((($l24 != (0.0)))) { goto B231; }
B232:
$l24 = 0.0;
B231:
$t80 = F1113::run($l6, $l24, $l8, $l11, $l20, $l21, $l22);
$l10 = $l10 + $t80;
goto B212;
B213:
$l23 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF)));
$l10 = $l23;
B212:
if (((((int)(((\abs(($l10 - $l23))) > (0.01)))) === 0))) { goto B193; }
F1518::run($l0, $l1, $l3, $l10);
B193:
if (((((int)(($l7 > (0.0)))) === 0))) { goto B109; }
goto B118;
B123:
if ((($l7 > (0.0)))) { goto B118; }
goto B109;
B120:
if (((((int)(($l7 > (0.0)))) === 0))) { goto B263; }
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
$l12 = (namespace\__loadI6416U($l2 + 100));
$l13 = (namespace\__loadI6432U($l2 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B263; }
F627::run($l3, $l13, 0.0, $l7);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B263:
namespace\__storeF64($l2 + 24, $l9);
F961::run($l0, $l1, $l2);
goto B26;
B119:
namespace\f48(1912994576, 151);
namespace\__trap();
B118:
F112::run($l0, $l3, 0.0, $l7);
goto B109;
B117:
if ((($l17 === 0))) { goto B115; }
B116:
$l25 = (int)(($l16 === 0));
$t90 = namespace\__loadI64($l0 + 2136);
$l16 = (namespace\__loadI32((($l3 + 88) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN)))) { goto B114; }
$l17 = ($l6 + 1352) & 0xFFFFFFFF;
$l16 = ((namespace\__loadI32($l0 + 2128)) + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t94 = namespace\__loadF64($l16 + 16);
$l18 = (namespace\__loadI328U((($l6 + 1656) & 0xFFFFFFFF)));
$l20 = ($l18) ? $t94 : (0.0);
$t96 = namespace\__loadF64($l16);
$l19 = (namespace\__loadI328U((($l6 + 1608) & 0xFFFFFFFF)));
$l21 = ($l19) ? $t96 : (0.0);
$l11 = (namespace\__loadF64($l16 + 32));
$l22 = (namespace\__loadF64($l16 + 48));
$l23 = (namespace\__loadF64($l16 + 64));
$l24 = (namespace\__loadF64($l16 + 80));
$l10 = (($l11 + $l22) + $l23) + $l24;
if ((((namespace\__loadI328U((($l6 + 1488) & 0xFFFFFFFF))) === 0))) { goto B320; }
namespace\f508(($l5 + 8) & 0xFFFFFFFF, ($l6 + 1472) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l5 + 8)) !== 1))) { goto B325; }
$t106 = namespace\__loadI328U((($l6 + 3037) & 0xFFFFFFFF));
$t107 = namespace\__loadI64($l5 + 16);
$t108 = F1188::run($t106, \unpack('e', \pack('q', $t107))[1], $l11, $l22, $l23, $l24);
$t109 = F1113::run($l6, $t108, $l8, $l11, $l22, $l23, $l24);
$l10 = $l10 + $t109;
goto B110;
B325:
$l10 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF)));
goto B110;
B320:
if (($l25)) { goto B111; }
if ((((namespace\__loadI328U((($l6 + 1416) & 0xFFFFFFFF))) === 0))) { goto B111; }
$t114 = namespace\f252($l17, $l8);
$t115 = namespace\f252(($l6 + 1400) & 0xFFFFFFFF, $l8);
$l26 = (((($l8 - $t114) - $t115) - $l21) - $l20) - $l10;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B346; }
if ((($l26 != (0.0)))) { goto B345; }
B346:
$l26 = 0.0;
B345:
$t118 = F1113::run($l6, $l26, $l8, $l11, $l22, $l23, $l24);
$l10 = $l10 + $t118;
goto B110;
B115:
$l17 = (namespace\__loadI328U($l18));
if ((($l16 === 0))) { goto B113; }
if (((($l17 & 255) === 0))) { goto B109; }
if (((namespace\__loadI328U((($l6 + 1488) & 0xFFFFFFFF))))) { goto B367; }
$t124 = namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF));
F1518::run($l0, $l1, $l3, $l4 + $t124);
goto B109;
B367:
if (((namespace\__loadI328U((($l6 + 1608) & 0xFFFFFFFF))))) { goto B109; }
if (((namespace\__loadI328U((($l6 + 1656) & 0xFFFFFFFF))))) { goto B112; }
F112::run($l0, $l3, 0.0, $l15);
goto B109;
B114:
namespace\f48(1912994576, 252);
namespace\__trap();
B113:
if (((($l17 & 255) === 0))) { goto B109; }
B112:
F112::run($l0, $l3, 0.0, $l4);
goto B109;
B111:
$l16 = (namespace\__loadI328U((($l6 + 1560) & 0xFFFFFFFF)));
if ((($l16 === 2))) { goto B394; }
if ((($l16 !== 3))) { goto B399; }
if ((((namespace\__loadF64((($l6 + 1552) & 0xFFFFFFFF))) != (0.0)))) { goto B394; }
B399:
$l16 = (namespace\__loadI328U((($l6 + 1584) & 0xFFFFFFFF)));
if ((($l16 === 2))) { goto B394; }
if ((($l16 !== 3))) { goto B393; }
if ((((namespace\__loadF64((($l6 + 1576) & 0xFFFFFFFF))) == (0.0)))) { goto B393; }
B394:
$l26 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF))) - $l10;
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B417; }
if ((($l26 != (0.0)))) { goto B416; }
B417:
$l26 = 0.0;
B416:
$t143 = F1113::run($l6, $l26, $l8, $l11, $l22, $l23, $l24);
$l10 = $l10 + $t143;
goto B110;
B393:
$l10 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF)));
B110:
$l16 = ($l3 + 24) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l16));
if (((((int)(((\abs(($l10 - $l11))) > (0.01)))) === 0))) { goto B434; }
F1518::run($l0, $l1, $l3, $l10);
$l11 = (namespace\__loadF64($l16));
B434:
$t148 = namespace\__loadI328U($l6 + 3074);
$t149 = F1116::run($l17, ($l6 + 1400) & 0xFFFFFFFF, (int)(($l19 === 0)), (int)(($l18 === 0)), $l21, $l20, $l14, $l8, $l11, 0, 0.0, 0.0, $t148);
$t150 = namespace\__loadF64((($l3 + 8) & 0xFFFFFFFF));
$l10 = $t149 - $t150;
if (((((int)(((\abs($l10)) > (0.001)))) === 0))) { goto B109; }
F112::run($l0, $l3, 0.0, $l10);
B109:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
B51:
namespace\f48(1912994576, 43);
namespace\__trap();
B29:
namespace\f48(1912994576, 9);
namespace\__trap();
B26:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
