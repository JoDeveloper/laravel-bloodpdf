<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1976 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadF64($l1));
if ((($l9 <= (0.0)))) { goto B17; }
$l10 = (namespace\__loadI328U($l1 + 12));
if ((($l10 < 2))) { goto B17; }
$l11 = (namespace\__loadI328U($l1 + 11));
if ((($l11 === 0))) { goto B17; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
if ((($l10 === 2))) { goto B34; }
if (((($l10 & 14) === 8))) { goto B31; }
$l12 = (int)(($l10 === 6));
if (($l12)) { goto B40; }
$t9 = ($l10 + 4294967291) & 0xFFFFFFFF;
if ($t9 === 0) { goto B39; } elseif ($t9 === 1) { goto B32; } elseif ($t9 === 2) { goto B40; } else { goto B32; }
B40:
F1440::run(($l8 + 336) & 0xFFFFFFFF, $l1);
F1044::run(($l8 + 332) & 0xFFFFFFFF, $l1);
$l1 = (namespace\__loadI32($l8 + 332));
$l10 = (namespace\__loadI32($l8 + 336));
$l7 = ($l7 ^ $l12) & 1;
namespace\__storeI32($l8 + 328, ($l7) ? $l1 : $l10);
namespace\__storeI32($l8 + 324, ($l7) ? $l10 : $l1);
$l1 = ($l2 + 16) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64($l1));
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l6 = (namespace\__loadF64($l7));
$l10 = ($l2 + 24) & 0xFFFFFFFF;
$l5 = (namespace\__loadF64($l10));
$l11 = ($l2 + 40) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l11));
$l12 = ($l2 + 48) & 0xFFFFFFFF;
$l3 = (namespace\__loadF64($l12));
$l13 = ($l2 + 56) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l13));
$l15 = (namespace\__loadF64($l2));
$l16 = (namespace\__loadF64($l2 + 8));
$l17 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l8 + 40, $l17);
$l18 = (namespace\__loadI64($l2));
namespace\__storeI64($l8 + 32, $l18);
$l19 = (namespace\__loadI64($l1));
namespace\__storeI64($l8 + 48, $l19);
$l20 = (namespace\__loadI64($l10));
namespace\__storeI64($l8 + 56, $l20);
namespace\__storeI64($l8 + 280, $l20);
namespace\__storeI64($l8 + 272, $l19);
namespace\__storeI64($l8 + 264, $l17);
namespace\__storeI64($l8 + 256, $l18);
$l14 = ($l16 + $l14) * (0.5);
namespace\__storeF64($l8 + 312, $l14);
$l3 = ($l15 + $l3) * (0.5);
namespace\__storeF64($l8 + 304, $l3);
$l5 = ($l5 + $l4) * (0.5);
namespace\__storeF64($l8 + 296, $l5);
$l9 = ($l9 + $l6) * (0.5);
namespace\__storeF64($l8 + 288, $l9);
namespace\__storeI64($l8 + 232, (namespace\__loadI64($l11)));
namespace\__storeI64($l8 + 224, (namespace\__loadI64($l7)));
namespace\__storeI64($l8 + 248, (namespace\__loadI64($l13)));
namespace\__storeI64($l8 + 240, (namespace\__loadI64($l12)));
namespace\__storeF64($l8 + 216, $l5);
namespace\__storeF64($l8 + 208, $l9);
namespace\__storeF64($l8 + 200, $l14);
namespace\__storeF64($l8 + 192, $l3);
F1417::run($l0, ($l8 + 256) & 0xFFFFFFFF, ($l8 + 328) & 0xFFFFFFFF);
F1417::run($l0, ($l8 + 192) & 0xFFFFFFFF, ($l8 + 324) & 0xFFFFFFFF);
goto B17;
B39:
if (((((int)(($l9 < (1.5)))) === 0))) { goto B33; }
B34:
F1417::run($l0, $l2, $l1);
goto B17;
B33:
$l6 = 1.0;
$l5 = \floor((namespace\__fdiv(((\floor((($l9 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l5 < (1.0)))) { goto B125; }
$l6 = 1.0;
if ((($l5 != $l5))) { goto B125; }
$l6 = $l5;
if ((($l5 != (1.0)))) { goto B125; }
$l6 = 1.0;
B125:
$l9 = (namespace\f353(namespace\__fdiv(($l6 * (0.75)), $l9), 0.0, 0.5));
$l7 = ($l2 + 16) & 0xFFFFFFFF;
$l6 = (namespace\__loadF64($l7));
$l10 = ($l2 + 32) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l10));
$l11 = ($l2 + 24) & 0xFFFFFFFF;
$l5 = (namespace\__loadF64($l11));
$l12 = ($l2 + 40) & 0xFFFFFFFF;
$l15 = (namespace\__loadF64($l12));
$l13 = ($l2 + 48) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l13));
$l21 = ($l2 + 56) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l21));
$l4 = (namespace\__loadF64($l2));
$l3 = (namespace\__loadF64($l2 + 8));
$l17 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l8 + 40, $l17);
$l18 = (namespace\__loadI64($l2));
namespace\__storeI64($l8 + 32, $l18);
$l19 = (namespace\__loadI64($l7));
namespace\__storeI64($l8 + 48, $l19);
$l20 = (namespace\__loadI64($l11));
namespace\__storeI64($l8 + 56, $l20);
namespace\__storeI64($l8 + 144, $l19);
namespace\__storeI64($l8 + 152, $l20);
namespace\__storeI64($l8 + 136, $l17);
namespace\__storeI64($l8 + 128, $l18);
$l22 = $l22 - $l3;
namespace\__storeF64($l8 + 184, $l3 + ($l9 * $l22));
$l16 = $l16 - $l4;
namespace\__storeF64($l8 + 176, $l4 + ($l9 * $l16));
$l15 = $l15 - $l5;
namespace\__storeF64($l8 + 168, $l5 + ($l9 * $l15));
$l14 = $l14 - $l6;
namespace\__storeF64($l8 + 160, $l6 + ($l9 * $l14));
namespace\__storeI64($l8 + 104, (namespace\__loadI64($l12)));
namespace\__storeI64($l8 + 96, (namespace\__loadI64($l10)));
namespace\__storeI64($l8 + 120, (namespace\__loadI64($l21)));
namespace\__storeI64($l8 + 112, (namespace\__loadI64($l13)));
$l9 = (1.0) - $l9;
namespace\__storeF64($l8 + 88, $l5 + ($l9 * $l15));
namespace\__storeF64($l8 + 80, $l6 + ($l9 * $l14));
namespace\__storeF64($l8 + 72, $l3 + ($l9 * $l22));
namespace\__storeF64($l8 + 64, $l4 + ($l9 * $l16));
F1417::run($l0, ($l8 + 128) & 0xFFFFFFFF, $l1);
F1417::run($l0, ($l8 + 64) & 0xFFFFFFFF, $l1);
goto B17;
B32:
if (((((int)(($l9 < (2.25)))) === 0))) { goto B202; }
if ((($l11 !== 255))) { goto B202; }
if ((((($l10 + 4294967293) & 0xFFFFFFFF) > 1))) { goto B202; }
$t52 = namespace\__loadI32($l1);
F1977::run($l0, $l3, $l4, $l5, $l6, $t52, $l9, $l10);
goto B17;
B202:
F1418::run(($l8 + 8) & 0xFFFFFFFF, $l2);
F1842::run($l0, ($l8 + 8) & 0xFFFFFFFF, 0);
$t53 = namespace\__loadI32($l1);
F1977::run($l0, $l3, $l4, $l5, $l6, $t53, $l9, $l10);
F1414::run($l0);
goto B17;
B31:
F1440::run(($l8 + 348) & 0xFFFFFFFF, $l1);
F1044::run(($l8 + 344) & 0xFFFFFFFF, $l1);
namespace\__storeI32($l8 + 340, (namespace\__loadI32(((($l7 ^ ((int)((($l10 & 255) === 8)))) & 1) ? (($l8 + 344) & 0xFFFFFFFF) : (($l8 + 348) & 0xFFFFFFFF)))));
F1417::run($l0, $l2, ($l8 + 340) & 0xFFFFFFFF);
B17:
$__bloodpdfEngineG0 = ($l8 + 352) & 0xFFFFFFFF;
}
}
