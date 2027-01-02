<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1872 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 8);
if ((($l3 <= (0.0)))) { goto B19; }
$l9 = (namespace\__loadI32((((namespace\__loadI328U($l6 + 3043))) ? (($l6 + 3044) & 0xFFFFFFFF) : $l5)));
if ((($l9 >= 16777216))) { goto B18; }
B19:
namespace\__zero24($l0);
goto B17;
B18:
$t4 = namespace\__loadI3216S($l7 + 14);
$l5 = (namespace\__loadI3216U($l7 + 12));
$l10 = ($l5) ? ((float)$l5) : (1000.0);
$l11 = (\floor((namespace\__fdiv((((float)($t4 >= 0x80000000 ? $t4 - 0x100000000 : $t4)) * (65536.0)), $l10)))) * (1.52587890625E-5);
$l12 = $l4 * (1.3333333333333333);
$l13 = (namespace\__loadF64($l6 + 2960));
if ((($l13 > (0.0)))) { goto B43; }
$l14 = (namespace\__loadF64($l6 + 2968));
if ((($l14 > (0.0)))) { goto B42; }
$t10 = namespace\__loadI328U($l6 + 3124);
$l5 = namespace\__s16_32((namespace\__loadI3216U($l7 + 36)) & 65535);
$l15 = $t10 & ((int)((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > namespace\__s32(0))));
if (($l15)) { goto B41; }
$l14 = \floor(((namespace\__fdiv($l12, (12.0))) + (0.5)));
goto B40;
B43:
$l16 = 1.0;
$l14 = $l13 * (1.3333333333333333);
if ((($l14 < (1.0)))) { goto B62; }
$l16 = $l14;
if ((($l14 != (1.0)))) { goto B62; }
$l16 = 1.0;
B62:
$l14 = 0.75;
if ((($l13 < (0.75)))) { goto B39; }
$l14 = 0.75;
if ((($l13 == (0.75)))) { goto B39; }
$l14 = $l13;
goto B39;
B42:
$l16 = 1.0;
$l13 = namespace\__fdiv($l14, (100.0));
$l14 = $l12 * $l13;
if ((($l14 < (1.0)))) { goto B81; }
if ((($l14 != $l14))) { goto B81; }
$l16 = $l14;
if ((($l14 != (1.0)))) { goto B81; }
$l16 = 1.0;
B81:
$l14 = 0.75;
$l13 = $l4 * $l13;
if ((($l13 < (0.75)))) { goto B39; }
if ((($l13 != $l13))) { goto B39; }
$l14 = 0.75;
if ((($l13 == (0.75)))) { goto B39; }
$l14 = $l13;
goto B39;
B41:
$l14 = $l12 * (namespace\__fdiv(((float)($l5 & 65535)), $l10));
B40:
$l16 = 1.0;
if ((($l14 < (1.0)))) { goto B108; }
if ((($l14 != $l14))) { goto B108; }
$l16 = $l14;
if ((($l14 != (1.0)))) { goto B108; }
$l16 = 1.0;
B108:
if (($l15)) { goto B118; }
$l14 = $l16 * (0.75);
goto B39;
B118:
$l14 = 0.75;
$l13 = $l4 * (namespace\__fdiv(((float)($l5 & 65535)), $l10));
if ((($l13 < (0.75)))) { goto B39; }
if ((($l13 != $l13))) { goto B39; }
$l14 = 0.75;
if ((($l13 == (0.75)))) { goto B39; }
$l14 = $l13;
B39:
$l11 = $l12 * $l11;
$l13 = $l16;
$l5 = (namespace\__loadI328U($l6 + 3123));
if (((($l5 & 6) !== 2))) { goto B137; }
$l13 = 1.0;
$l17 = \floor(($l16 + (0.5)));
if ((($l17 < (1.0)))) { goto B137; }
if ((($l17 != $l17))) { goto B137; }
$l13 = $l17;
if ((($l17 != (1.0)))) { goto B137; }
$l13 = 1.0;
B137:
$l17 = $l11 + (0.5);
$l15 = ((int)(($l14 < (2.25)))) & ((int)(($l5 === 3)));
$l11 = ($l15) ? ((\floor(($l1 * (1.3333333333333333)))) * (0.75)) : $l1;
$l3 = $l1 + $l3;
$l3 = ($l15) ? ((\floor(($l3 * (1.3333333333333333)))) * (0.75)) : $l3;
if ((((namespace\__loadI328U($l6 + 3083)) !== 1))) { goto B158; }
if ((((namespace\__loadI328U((($l6 + 2328) & 0xFFFFFFFF))) === 0))) { goto B163; }
$l1 = \floor((((namespace\f245(($l6 + 2312) & 0xFFFFFFFF, $l4)) * (1.3333333333333333)) + (0.5)));
goto B162;
B163:
$l18 = 1.0;
$l1 = 1.0;
$l7 = (namespace\__loadI3216S($l7 + 34));
$l4 = \floor((((($l16 >= (2.0))) ? (0.5) : (($l16 + (-1.0)) * (-0.5))) - ($l12 * (namespace\__fdiv((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(0))) ? ((float)($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)) : ($l10 * (-0.095))), $l10)))));
if ((($l4 < (1.0)))) { goto B173; }
$l1 = 1.0;
if ((($l4 != $l4))) { goto B173; }
$l1 = $l4;
if ((($l4 != (1.0)))) { goto B173; }
$l1 = 1.0;
B173:
$l4 = \floor(((namespace\__fdiv($l12, (12.0))) + (0.5)));
if ((($l4 < (1.0)))) { goto B187; }
if ((($l4 != $l4))) { goto B187; }
$l18 = $l4;
if ((($l4 != (1.0)))) { goto B187; }
$l18 = 1.0;
B187:
if (((((int)(($l16 > ($l18 + (0.5))))) === 0))) { goto B162; }
$l1 = 1.0;
$l16 = \ceil(($l16 * (0.5)));
if ((($l16 < (1.0)))) { goto B162; }
if ((($l16 != $l16))) { goto B162; }
$l1 = $l16;
if ((($l16 != (1.0)))) { goto B162; }
$l1 = 1.0;
B162:
$l16 = $l2 + ((($l13 * (0.5)) + $l1) * (0.75));
$l1 = 0.0;
if ((($l5 !== 4))) { goto B213; }
$l1 = $l14 * (1.72);
if ((($l1 > (1.72)))) { goto B213; }
$l1 = 1.72;
B213:
F2525::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l16 + $l1, $l3, $l9, $l14, $l5);
B158:
$l1 = \floor($l17);
if ((((namespace\__loadI328U($l6 + 3084)) !== 1))) { goto B224; }
$l4 = $l2 + ((($l13 * (0.5)) - (\floor((($l1 * (0.38)) + (0.5))))) * (0.75));
$l16 = 0.0;
if ((($l5 !== 1))) { goto B230; }
$l16 = $l14;
if ((($l14 > (0.75)))) { goto B230; }
$l16 = 0.75;
B230:
F2525::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l4 + $l16, $l3, $l9, $l14, $l5);
B224:
if ((((namespace\__loadI328U($l6 + 3085)) !== 1))) { goto B240; }
$l16 = $l2 + ((($l13 * (0.5)) - ($l1 + $l13)) * (0.75));
$l1 = 0.0;
if ((($l5 !== 1))) { goto B246; }
$l1 = $l14;
if ((($l14 > (0.75)))) { goto B246; }
$l1 = 0.75;
B246:
F2525::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l16 - $l1, $l3, $l9, $l14, $l5);
B240:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l8 + 8)));
B17:
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
}
}
