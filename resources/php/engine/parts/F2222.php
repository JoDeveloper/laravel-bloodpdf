<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2222 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F924::run(($l6 + 120) & 0xFFFFFFFF, $l2);
$l2 = 0;
if ((((namespace\__loadI328U($l6 + 120)) !== 1))) { goto B12; }
$l7 = (namespace\__loadF64($l6 + 128));
$l8 = (namespace\__loadI328U($l6 + 136));
F924::run(($l6 + 96) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l6 + 96)) !== 1))) { goto B12; }
$l9 = (namespace\__loadF64($l6 + 104));
$l3 = $l1 & 1;
$l10 = (namespace\__loadI328U($l6 + 112));
if (((($l1 & 255) >= 2))) { goto B30; }
$l7 = (namespace\f290(($l8 & 1) ? (namespace\__fdiv($l7, (100.0))) : $l7, 0.0, 1.0));
goto B29;
B30:
$l7 = (namespace\f290($l7, 0.0, 100.0));
B29:
if ((($l3 === 0))) { goto B44; }
F922::run(($l6 + 56) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l6 + 56)) !== 1))) { goto B12; }
if (((($l10 & 1) === 0))) { goto B51; }
if (((($l1 & 255) > 1))) { goto B54; }
$l9 = namespace\__fdiv(($l9 * (0.4)), (100.0));
goto B51;
B54:
$l9 = $l9 * (1.5);
B51:
$l11 = (namespace\__loadF64($l6 + 64));
$l12 = 0.0;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B65; }
$l12 = $l9;
if ((($l9 != (0.0)))) { goto B65; }
$l12 = 0.0;
B65:
$l11 = namespace\__fdiv(($l11 * (3.141592653589793)), (180.0));
$t19 = F211::run($l11);
$l9 = $l12 * $t19;
$t20 = F212::run($l11);
$l12 = $l12 * $t20;
goto B43;
B44:
F924::run(($l6 + 72) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI328U($l6 + 72)) !== 1))) { goto B12; }
$l12 = (namespace\__loadF64($l6 + 80));
$l2 = (namespace\__loadI328U($l6 + 88));
if (((($l10 & 1) === 0))) { goto B90; }
if (((($l1 & 255) >= 2))) { goto B93; }
$l9 = namespace\__fdiv(($l9 * (0.4)), (100.0));
if (($l2 & 1)) { goto B89; }
goto B41;
B93:
$l9 = $l9 * (1.25);
if (((($l2 & 1) === 0))) { goto B42; }
goto B88;
B90:
if (((($l2 & 1) === 0))) { goto B43; }
if (((($l1 & 255) > 1))) { goto B88; }
B89:
$l12 = namespace\__fdiv(($l12 * (0.4)), (100.0));
goto B41;
B88:
$l12 = $l12 * (1.25);
goto B42;
B43:
if (((($l1 & 255) <= 1))) { goto B41; }
B42:
F2025::run(($l6 + 32) & 0xFFFFFFFF, $l7, $l9, $l12);
$l7 = (namespace\__loadF64($l6 + 48));
$l9 = (namespace\__loadF64($l6 + 40));
$l12 = (namespace\__loadF64($l6 + 32));
goto B40;
B41:
F2027::run(($l6 + 8) & 0xFFFFFFFF, $l7, $l9, $l12);
$l7 = (namespace\__loadF64($l6 + 24));
$l9 = (namespace\__loadF64($l6 + 16));
$l12 = (namespace\__loadF64($l6 + 8));
B40:
namespace\__storeI328($l0 + 40, 0);
namespace\__storeF64($l0 + 32, $l5);
namespace\__storeF64($l0 + 8, $l12);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 24, $l7);
$l2 = 1;
B12:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
}
}
