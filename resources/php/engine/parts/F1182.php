<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1182 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI64($l1 + 2872);
$l3 = (namespace\__loadI32($l1 + 3448));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$t3 = namespace\__loadF64($l1 + 3376);
$t4 = namespace\__loadF64($l1 + 3384);
$l4 = $t3 + $t4;
$l5 = ((namespace\__loadI32($l1 + 2864)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 3492)) === 0))) { goto B25; }
$l6 = 0.0;
$l7 = (namespace\__loadF64($l5 + 856)) - $l4;
$l4 = $l7;
goto B24;
B25:
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B12; }
$l8 = ((namespace\__loadI32($l1 + 3452)) + 1) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B11; }
$t12 = namespace\__loadI328U($l1 + 3499);
$t13 = namespace\__loadF64($l5 + 864);
F604::run(($l2 + 8) & 0xFFFFFFFF, ($l1 + 2392) & 0xFFFFFFFF, ($l1 + 1640) & 0xFFFFFFFF, $l3, ($l1 + 2912) & 0xFFFFFFFF, $t12, $t13, $l8);
$l9 = 1.0;
$l10 = (namespace\__loadF64($l5 + 824));
$l7 = (namespace\__loadF64($l2 + 832));
$l6 = $l10 - $l7;
if (((((int)(($l6 > (0.0)))) === 0))) { goto B46; }
$l9 = (\floor((namespace\__fdiv($l10, ((($l7 > (1.0))) ? $l7 : (1.0)))))) + (1.0);
B46:
$l10 = (namespace\__loadF64($l2 + 864));
$l7 = $l10 - $l4;
$l4 = (namespace\__fdiv($l10, $l9)) - $l4;
F460::run(($l2 + 8) & 0xFFFFFFFF);
B24:
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeF64($l0, $l6);
$__bloodpdfEngineG0 = ($l2 + 928) & 0xFFFFFFFF;
return;
B13:
namespace\f48(1940726891, 1);
namespace\__trap();
B12:
namespace\f45(1940726891, 35);
namespace\__trap();
B11:
namespace\f45(1940726891, 46);
namespace\__trap();
}
}
