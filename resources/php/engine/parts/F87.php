<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F87 {
public static function run($l0, $l1, $l2) {
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$t0 = namespace\__loadI64($l2 + 136);
$l3 = (namespace\__loadI32($l1 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B8; }
$l4 = 0.0;
$l2 = ((namespace\__loadI32($l2 + 128)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadF64($l2 + 64));
$l6 = 0.0;
$t5 = namespace\__loadF64($l1 + 16);
$l7 = (namespace\__loadF64($l2 + 88));
$t7 = namespace\__loadF64($l2 + 72);
$l8 = ($t5 - $l7) - $t7;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B20; }
$l6 = $l8;
if ((($l8 != (0.0)))) { goto B20; }
$l6 = 0.0;
B20:
$l8 = (namespace\__loadF64($l1 + 8));
$l9 = (namespace\__loadF64($l1));
$t12 = namespace\__loadF64($l1 + 24);
$t13 = namespace\__loadF64($l2 + 80);
$l10 = ($t12 - $l5) - $t13;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B37; }
$l4 = $l10;
if ((($l10 != (0.0)))) { goto B37; }
$l4 = 0.0;
B37:
namespace\__storeF64($l0 + 24, $l4);
namespace\__storeF64($l0 + 16, $l6);
namespace\__storeF64($l0 + 8, $l8 + $l5);
namespace\__storeF64($l0, $l9 + $l7);
return;
B8:
namespace\f48(1203441093, 1);
namespace\__trap();
}
}
