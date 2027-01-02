<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F601 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI32($l1 + 84));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B14; }
$l12 = (namespace\__loadI32($l2 + 84));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B13; }
$l12 = ($l5 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l12 + 3060)) & 6) === 2))) { goto B26; }
if ((((int)(((namespace\__loadI328U($l12 + 3111)) !== 0))) & $l4)) { goto B26; }
$l5 = ($l5 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l5 + 3062) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF) & 255) > 2))) { goto B26; }
$l4 = 0;
$t11 = ((namespace\__loadI328U($l1 + 106)) + 4294967292) & 0xFFFFFFFF;
if ($t11 === 0) { goto B25; } elseif ($t11 === 1) { goto B26; } else { goto B24; }
B26:
namespace\__copy($__bloodpdfEngineM, $l0, $l3, 40);
goto B23;
B25:
if (((namespace\__loadI328U($l5 + 3095)))) { goto B24; }
if ((((namespace\__loadI328U($l5 + 3094)) > 1))) { goto B24; }
$l4 = (int)(((namespace\__loadI328U($l5 + 3097)) < 2));
B24:
F446::run(($l10 + 112) & 0xFFFFFFFF, $l1, $l7, $l8, $l9);
$t17 = namespace\__loadF64($l10 + 128);
$l13 = (namespace\__loadF64($l10 + 136));
$t19 = namespace\__loadI328U($l5 + 3128);
F961::run($l10, $l12, $t17, $l13, $t19);
$l14 = (namespace\__loadF64($l10 + 8));
$l15 = (namespace\__loadF64($l10));
$l5 = (namespace\__loadI328U($l2 + 106));
if ((($l5 !== 3))) { goto B68; }
F1489::run(($l10 + 80) & 0xFFFFFFFF, $l2, $l7, $l8, $l9);
goto B67;
B68:
namespace\__storeI64($l10 + 104, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l10 + 96, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l10 + 88, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l10 + 80, (namespace\__loadI64($l2)));
if (($l4 & ((int)(($l5 === 14))))) { goto B66; }
B67:
$l16 = (namespace\__loadF64($l10 + 104));
$l13 = (namespace\__loadF64($l10 + 88));
goto B65;
B66:
$l17 = 0.0;
$l16 = (namespace\__loadF64($l10 + 104));
$t32 = namespace\__loadF64($l10 + 120);
$t33 = namespace\__loadF64($l10 + 88);
$t34 = $t32 + $l13;
$l13 = $t33;
$l18 = $t34 - $l13;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B96; }
$l17 = $l18;
if ((($l18 != (0.0)))) { goto B96; }
$l17 = 0.0;
B96:
if ((($l16 < $l17))) { goto B65; }
if ((($l16 == $l17))) { goto B111; }
$l16 = $l17;
goto B65;
B111:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
B65:
$l14 = $l13 - $l14;
$l16 = $l14 + $l16;
$l15 = (namespace\__loadF64($l10 + 80)) - $l15;
$t40 = namespace\__loadF64($l10 + 96);
$l13 = $l15 + $t40;
if ((($l5 !== 3))) { goto B126; }
$l6 = (namespace\__loadI64($l7 + 136));
goto B125;
B126:
$l6 = (namespace\__loadI64($l7 + 136));
$l2 = (namespace\__loadI32($l2 + 88));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B12; }
$l2 = ((namespace\__loadI32($l7 + 128)) + ((($l2 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t47 = namespace\__loadF64($l2 + 16);
$l16 = $l16 + $t47;
$t48 = namespace\__loadF64($l2 + 8);
$l13 = $l13 + $t48;
$t49 = namespace\__loadF64($l2);
$l14 = $l14 - $t49;
$t50 = namespace\__loadF64($l2 + 24);
$l15 = $l15 - $t50;
B125:
$l2 = (namespace\__loadI32($l1 + 88));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B11; }
$l2 = ((namespace\__loadI32($l7 + 128)) + ((($l2 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t54 = namespace\__loadF64($l2 + 48);
namespace\__storeF64($l10 + 72, $l16 + $t54);
$t55 = namespace\__loadF64($l2 + 40);
namespace\__storeF64($l10 + 64, $l13 + $t55);
$t56 = namespace\__loadF64($l2 + 32);
namespace\__storeF64($l10 + 56, $l14 - $t56);
$t57 = namespace\__loadF64($l2 + 56);
namespace\__storeF64($l10 + 48, $l15 - $t57);
if ((((namespace\__loadI328U($l3)) === 0))) { goto B165; }
F602::run(($l10 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, ($l10 + 48) & 0xFFFFFFFF);
goto B164;
B165:
namespace\__storeI64($l10 + 40, (namespace\__loadI64($l10 + 72)));
namespace\__storeI64($l10 + 32, (namespace\__loadI64($l10 + 64)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l10 + 56)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l10 + 48)));
B164:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l10 + 24)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l10 + 32)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l10 + 40)));
B23:
$__bloodpdfEngineG0 = ($l10 + 144) & 0xFFFFFFFF;
return;
B14:
namespace\f48(1586641917, 1);
namespace\__trap();
B13:
namespace\f48(1586641917, 8);
namespace\__trap();
B12:
namespace\f48(1586641917, 154);
namespace\__trap();
B11:
namespace\f48(1586641917, 166);
namespace\__trap();
}
}
