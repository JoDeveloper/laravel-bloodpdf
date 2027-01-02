<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1490 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = namespace\__loadI64($l3 + 264);
$l8 = (namespace\__loadI32($l1 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B18; }
$l9 = (namespace\__loadI32($l3 + 256));
$l10 = (namespace\__loadI328U($l1 + 106));
if ((($l10 !== 3))) { goto B27; }
F1489::run(($l7 + 88) & 0xFFFFFFFF, $l1, $l4, $l5, $l6);
goto B26;
B27:
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l7 + 104, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l7 + 96, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l7 + 88, (namespace\__loadI64($l1)));
B26:
$l3 = ((($l7 + 152) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l7 + 104));
if (((((int)(($l11 > (0.0)))) === 0))) { goto B45; }
$l12 = (namespace\__loadF64($l7 + 112));
if (((((int)(($l12 > (0.0)))) === 0))) { goto B45; }
$l13 = (namespace\__loadF64($l7 + 96));
namespace\__storeF64($l7 + 168, $l13);
$l14 = (namespace\__loadF64($l7 + 88));
namespace\__storeF64($l7 + 160, $l14);
namespace\__storeI328($l7 + 152, 1);
$l15 = $l13 + $l12;
namespace\__storeF64($l7 + 184, $l15);
$l16 = $l14 + $l11;
namespace\__storeF64($l7 + 176, $l16);
if ((((namespace\__loadI328U($l2)) === 0))) { goto B15; }
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l3)));
F602::run($l3, ($l7 + 120) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
goto B16;
B45:
namespace\__storeI328($l7 + 152, 0);
if (((namespace\__loadI328U($l2)))) { goto B17; }
goto B14;
B18:
namespace\f48(1501782966, 1);
namespace\__trap();
B17:
$t24 = namespace\__loadF64($l2 + 24);
$t25 = namespace\__loadF64($l2 + 8);
if (((((int)(($t24 > $t25))) === 0))) { goto B14; }
$t27 = namespace\__loadF64($l2 + 32);
$t28 = namespace\__loadF64($l2 + 16);
if (((((int)(($t27 > $t28))) === 0))) { goto B14; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l2)));
B16:
namespace\__storeI328($l7 + 152, 1);
$l15 = (namespace\__loadF64($l7 + 184));
$l16 = (namespace\__loadF64($l7 + 176));
$l13 = (namespace\__loadF64($l7 + 168));
$l14 = (namespace\__loadF64($l7 + 160));
B15:
if ((($l10 === 3))) { goto B14; }
if ((0)) { goto B14; }
$l3 = ($l9 + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F164::run($l3)) & 1) === 0))) { goto B14; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
F571::run(($l7 + 40) & 0xFFFFFFFF, $l3, $l1);
F946::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, $l14, $l13);
$l11 = (namespace\__loadF64($l7 + 32));
namespace\__storeF64($l7 + 280, $l11);
$l12 = (namespace\__loadF64($l7 + 24));
namespace\__storeF64($l7 + 272, $l12);
namespace\__storeF64($l7 + 264, $l11);
namespace\__storeF64($l7 + 256, $l12);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 3))) { goto B136; }
F946::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, (($l1 === 1)) ? $l14 : $l16, ($l1) ? $l15 : $l13);
$l11 = (namespace\__loadF64($l7 + 16));
namespace\__storeF64($l7 + 248, $l11);
$l12 = (namespace\__loadF64($l7 + 8));
namespace\__storeF64($l7 + 240, $l12);
namespace\__storeF64($l7 + 232, $l11);
namespace\__storeF64($l7 + 224, $l12);
F602::run(($l7 + 192) & 0xFFFFFFFF, ($l7 + 256) & 0xFFFFFFFF, ($l7 + 224) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 280, (namespace\__loadI64($l7 + 216)));
namespace\__storeI64($l7 + 272, (namespace\__loadI64($l7 + 208)));
namespace\__storeI64($l7 + 264, (namespace\__loadI64($l7 + 200)));
namespace\__storeI64($l7 + 256, (namespace\__loadI64($l7 + 192)));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B136:
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l7 + 280)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 272)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 264)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 256)));
namespace\__storeI328($l0, 1);
goto B13;
B14:
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 152) & 0xFFFFFFFF, 40);
B13:
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
}
}
