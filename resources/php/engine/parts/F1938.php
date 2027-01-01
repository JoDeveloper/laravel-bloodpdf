<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1938 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l8 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l1 = ($l1 + 472) & 0xFFFFFFFF;
F544::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l2);
if (((namespace\__loadI328U($l8 + 3035)))) { goto B6; }
namespace\__storeI32($l8 + 3032, $l4);
B6:
if ((((namespace\__loadF64($l3)) != (0.0)))) { goto B12; }
if ((((namespace\__loadF64($l3 + 8)) != (0.0)))) { goto B12; }
if ((((namespace\__loadF64($l3 + 16)) != (0.0)))) { goto B12; }
if ((((namespace\__loadF64($l3 + 24)) != (0.0)))) { goto B12; }
namespace\__storeI64($l3 + 24, 4604930618986332160);
namespace\__storeI64($l3 + 16, 4604930618986332160);
namespace\__storeI64($l3 + 8, 4604930618986332160);
namespace\__storeI64($l3, 4604930618986332160);
namespace\__storeI328($l8 + 2766, 0);
namespace\__storeI3216($l8 + 2764, 2);
namespace\__storeI32($l8 + 2760, $l5);
namespace\__storeI64($l8 + 2752, 4604930618986332160);
namespace\__storeI328($l8 + 2750, 0);
namespace\__storeI3216($l8 + 2748, 2);
namespace\__storeI32($l8 + 2744, $l5);
namespace\__storeI64($l8 + 2736, 4604930618986332160);
namespace\__storeI328($l8 + 2734, 0);
namespace\__storeI3216($l8 + 2732, 2);
namespace\__storeI32($l8 + 2728, $l5);
namespace\__storeI64($l8 + 2720, 4604930618986332160);
namespace\__storeI328($l8 + 2718, 0);
namespace\__storeI3216($l8 + 2716, 2);
namespace\__storeI32($l8 + 2712, $l5);
namespace\__storeI64($l8 + 2704, 4604930618986332160);
B12:
if (((((F1424::run(($l8 + 768) & 0xFFFFFFFF)) & 1) === 0))) { goto B46; }
namespace\__storeI64($l8 + 824, 0);
namespace\__storeI64($l8 + 816, 0);
namespace\__storeI64($l8 + 808, -4647714812233515008);
namespace\__storeI64($l8 + 800, -4647714812233515008);
namespace\__storeF64($l8 + 792, $l6);
namespace\__storeF64($l8 + 784, $l6);
namespace\__storeF64($l8 + 776, $l6);
namespace\__storeF64($l8 + 768, $l6);
B46:
if (((($l7 & 1) === 0))) { goto B59; }
namespace\__storeI328($l8 + 3046, 1);
B59:
$l6 = (namespace\__loadF64($l8 + 2832));
$l3 = (F140::run($l1, ($l8 + 8) & 0xFFFFFFFF));
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeI32($l0, $l3);
$__bloodpdfEngineG0 = ($l8 + 3136) & 0xFFFFFFFF;
}
}
