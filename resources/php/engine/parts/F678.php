<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F678 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l12 = 0;
if (((($l3 & 6) === 2))) { goto B7; }
if ((($l2 === 4294967295))) { goto B7; }
$t2 = namespace\__loadI64($l0 + 2624);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B7; }
$l13 = (namespace\__loadI64((((((namespace\__loadI32($l0 + 2616)) + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF)));
if (((($l13 & 255) !== 1))) { goto B7; }
$l12 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t7 = namespace\f464($l0);
if (((((int)(($l1 > ($t7 + (0.02))))) === 0))) { goto B21; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B21; }
$t11 = F451::run($l0);
if (((((int)(($l1 <= ($t11 + (0.02))))) === 0))) { goto B21; }
F467::run($l0);
B21:
$l14 = (F457::run($l0));
$l15 = (namespace\__loadF64($l0 + 3144));
$l16 = (F451::run($l0));
$l3 = (namespace\__loadI32($l0 + 3224));
$l2 = (namespace\f74($l6, 40, 1587177639));
namespace\__storeI32($l2 + 36, $l3);
namespace\__storeI32($l2 + 32, $l12);
namespace\__storeF64($l2 + 24, $l16);
namespace\__storeF64($l2 + 16, $l5);
namespace\__storeF64($l2 + 8, $l14 + $l15);
namespace\__storeF64($l2, $l4);
namespace\__storeI328($l0 + 3270, 0);
$t18 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l1 + $t18);
$t19 = namespace\__loadI6432U($l0 + 3224);
F469::run($l0, $l7, $l8, $l9, $l10, $l11, $t19);
$l12 = 1;
B7:
return $l12;
}
}
