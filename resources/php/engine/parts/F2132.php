<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2132 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 3408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$t0 = namespace\__loadI64($l0 + 2432);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B11:
$t4 = namespace\__loadI64($l0 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B19; }
$l8 = (namespace\__loadF64($l2 + 120));
$l9 = (namespace\__loadF64($l2 + 56));
$l10 = (namespace\__loadF64($l2 + 48));
$l11 = (namespace\__loadF64($l2 + 40));
$l12 = (namespace\__loadF64($l2 + 32));
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f552(($l6 + 8) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l3);
$l3 = 0.0;
if ((((namespace\__loadI64($l6 + 8)) !== 1))) { goto B37; }
$t14 = namespace\__loadI328U((($l13 + 3037) & 0xFFFFFFFF));
$t15 = namespace\__loadI64($l6 + 16);
$t16 = namespace\__loadF64($l2);
$t17 = namespace\__loadF64((($l2 + 16) & 0xFFFFFFFF));
$l3 = (F1191::run($t14, \unpack('e', \pack('q', $t15))[1], $t16, $t17, $l12, $l10));
B37:
if ((((namespace\__loadI328U($l13 + 2708)) !== 8))) { goto B48; }
if ((((namespace\__loadI328U($l13 + 2740)) !== 8))) { goto B48; }
if (((((int)(((namespace\__loadF64($l13 + 2696)) <= (0.8)))) === 0))) { goto B48; }
if (((((F105::run(($l13 + 2704) & 0xFFFFFFFF, ($l13 + 3028) & 0xFFFFFFFF)) & 1) === 0))) { goto B48; }
if (((namespace\__loadI328U((($l13 + 3027) & 0xFFFFFFFF))))) { goto B48; }
$l13 = ($l0 + 472) & 0xFFFFFFFF;
F544::run(($l6 + 280) & 0xFFFFFFFF, $l13, $l7);
namespace\__storeI32($l6 + 3032, 4293848814);
namespace\__storeI32($l6 + 3016, 4293848814);
namespace\__storeI32($l6 + 3000, 4293848814);
namespace\__storeI32($l6 + 2984, 4293848814);
$l7 = (F140::run($l13, ($l6 + 280) & 0xFFFFFFFF));
B48:
namespace\__storeF64($l6 + 272, $l9);
namespace\__storeF64($l6 + 256, $l11);
namespace\__storeI64($l6 + 216, (namespace\__loadI64($l2)));
namespace\__storeI64($l6 + 224, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l6 + 232, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l6 + 240, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l6 + 184, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l6 + 192, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l6 + 200, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l6 + 208, (namespace\__loadI64($l2 + 88)));
namespace\__storeF64($l6 + 264, $l10);
namespace\__storeF64($l6 + 248, $l12);
$l9 = (namespace\__loadF64($l2 + 16));
$l11 = (namespace\__loadF64($l2));
$l2 = (F145::run(($l0 + 3024) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF));
namespace\__storeI64($l6 + 160, 0);
namespace\__storeI64($l6 + 152, 0);
namespace\__storeF64($l6 + 168, $l8);
namespace\__storeI64($l6 + 128, 0);
namespace\__storeI64($l6 + 136, 0);
namespace\__storeI64($l6 + 144, 0);
namespace\__storeF64($l6 + 176, (($l9 + ($l3 + $l11)) + $l12) + $l10);
F146::run(($l6 + 24) & 0xFFFFFFFF, 0, ($l6 + 152) & 0xFFFFFFFF, $l7, $l2, 0, 0, ($l6 + 128) & 0xFFFFFFFF);
F871::run($l0, ($l6 + 24) & 0xFFFFFFFF, $l1, $l4);
namespace\f114($l5, ($l6 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 3408) & 0xFFFFFFFF;
return;
B19:
namespace\f48(157412587, 3);
namespace\__trap();
}
}
