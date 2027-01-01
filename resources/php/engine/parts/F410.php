<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F410 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l5 = (namespace\__loadF64($l1 + 72));
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B11; }
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 24, (namespace\__loadF64($l1 + 24)));
namespace\__storeF64($l0 + 8, (namespace\__loadF64($l1 + 8)));
$t4 = namespace\__loadF64($l1);
$t5 = namespace\__loadF64($l1 + 64);
namespace\__storeF64($l0, $t4 + $t5);
return;
B11:
$l6 = (namespace\__loadI32($l1 + 92));
if ((($l6 === 4294967295))) { goto B26; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B26; }
$l3 = ($l3 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l3 + 112) & 0xFFFFFFFF))) === 0))) { goto B26; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64((($l3 + 144) & 0xFFFFFFFF))));
namespace\__storeI64($l0 + 16, (namespace\__loadI64((($l3 + 136) & 0xFFFFFFFF))));
namespace\__storeI64($l0 + 8, (namespace\__loadI64((($l3 + 128) & 0xFFFFFFFF))));
namespace\__storeI64($l0, (namespace\__loadI64((($l3 + 120) & 0xFFFFFFFF))));
return;
B26:
$t15 = namespace\__loadI64($l2 + 136);
$l3 = (namespace\__loadI32($l1 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B47; }
$l2 = ((namespace\__loadI32($l2 + 128)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l2 + 64));
$t20 = namespace\__loadF64($l1 + 8);
$l8 = $l7 + $t20;
$l5 = (namespace\__loadF64($l2 + 32));
$l9 = (namespace\__loadF64($l2 + 88));
$t23 = namespace\__loadF64($l1);
$l10 = $l9 + $t23;
$l11 = 0.0;
$l12 = (namespace\__loadF64($l2 + 80));
$l13 = (namespace\__loadF64($l2 + 48));
$l14 = 0.0;
$t26 = namespace\__loadF64($l1 + 16);
$t27 = namespace\__loadF64($l2 + 72);
$t28 = namespace\__loadF64($l2 + 56);
$t29 = ($t26 - $l9) - $t27;
$l9 = $t28;
$t30 = namespace\__loadF64($l2 + 40);
$l15 = ($t29 - $l9) - $t30;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B71; }
$l14 = $l15;
if ((($l15 != (0.0)))) { goto B71; }
$l14 = 0.0;
B71:
$l8 = $l5 + $l8;
$l9 = $l9 + $l10;
$l5 = ((((namespace\__loadF64($l1 + 24)) - $l7) - $l12) - $l5) - $l13;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B88; }
$l11 = $l5;
if ((($l5 != (0.0)))) { goto B88; }
$l11 = 0.0;
B88:
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l14);
namespace\__storeF64($l0 + 8, $l8);
namespace\__storeF64($l0, $l9);
return;
B47:
namespace\f48(1834655755, 49);
namespace\__trap();
}
}
