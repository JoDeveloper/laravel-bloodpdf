<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2172 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l6 = ($__bloodpdfEngineG0 - 3440) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$t0 = namespace\__loadI64($l0 + 2432);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B13:
$l8 = (namespace\__loadI64($l0 + 736));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
$l9 = (namespace\__loadF64($l2 + 120));
$l10 = (namespace\__loadF64($l2 + 56));
$l11 = (namespace\__loadF64($l2 + 48));
$l12 = (namespace\__loadF64($l2 + 40));
$l13 = (namespace\__loadF64($l2 + 32));
$l14 = (namespace\__loadI32($l0 + 728));
$l15 = ($l14 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f562(($l6 + 8) & 0xFFFFFFFF, ($l15 + 1496) & 0xFFFFFFFF, $l3);
$l3 = 0.0;
if ((((namespace\__loadI64($l6 + 8)) !== 1))) { goto B41; }
$t14 = namespace\__loadI328U((($l15 + 3061) & 0xFFFFFFFF));
$t15 = namespace\__loadI64($l6 + 16);
$t16 = namespace\__loadF64($l2);
$t17 = namespace\__loadF64((($l2 + 16) & 0xFFFFFFFF));
$l3 = (F1254::run($t14, \unpack('e', \pack('q', $t15))[1], $t16, $t17, $l13, $l11));
B41:
if ((((namespace\__loadI328U($l15 + 2732)) !== 8))) { goto B52; }
if ((((namespace\__loadI328U($l15 + 2764)) !== 8))) { goto B52; }
if (((((int)(((namespace\__loadF64($l15 + 2720)) <= (0.8)))) === 0))) { goto B52; }
if (((((F101::run(($l15 + 2728) & 0xFFFFFFFF, ($l15 + 3052) & 0xFFFFFFFF)) & 1) === 0))) { goto B52; }
if (((namespace\__loadI328U((($l15 + 3051) & 0xFFFFFFFF))))) { goto B52; }
F554::run(($l6 + 288) & 0xFFFFFFFF, $l14, $l8, $l7);
namespace\__storeI32($l6 + 3064, 4293848814);
namespace\__storeI32($l6 + 3048, 4293848814);
namespace\__storeI32($l6 + 3032, 4293848814);
namespace\__storeI32($l6 + 3016, 4293848814);
$l7 = (F134::run(($l0 + 472) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF));
B52:
namespace\__storeF64($l6 + 280, $l10);
namespace\__storeF64($l6 + 264, $l12);
namespace\__storeI64($l6 + 224, (namespace\__loadI64($l2)));
namespace\__storeI64($l6 + 232, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l6 + 240, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l6 + 248, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l6 + 192, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l6 + 200, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l6 + 208, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l6 + 216, (namespace\__loadI64($l2 + 88)));
namespace\__storeF64($l6 + 272, $l11);
namespace\__storeF64($l6 + 256, $l13);
$l10 = (namespace\__loadF64($l2 + 16));
$l12 = (namespace\__loadF64($l2));
$l2 = (F140::run(($l0 + 3024) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF));
namespace\__storeI64($l6 + 168, 0);
namespace\__storeI64($l6 + 160, 0);
namespace\__storeF64($l6 + 176, $l9);
namespace\__storeI64($l6 + 136, 0);
namespace\__storeI64($l6 + 144, 0);
namespace\__storeI64($l6 + 152, 0);
namespace\__storeF64($l6 + 184, (($l10 + ($l3 + $l12)) + $l13) + $l11);
F141::run(($l6 + 24) & 0xFFFFFFFF, 0, ($l6 + 160) & 0xFFFFFFFF, $l7, $l2, 0, 0, ($l6 + 136) & 0xFFFFFFFF);
F905::run($l0, ($l6 + 24) & 0xFFFFFFFF, $l1, $l4);
namespace\f145($l5, ($l6 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 3440) & 0xFFFFFFFF;
return;
B21:
namespace\f48(157412587, 3);
namespace\__trap();
}
}
