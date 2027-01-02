<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1960 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l8 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI32($l1 + 728);
$t1 = namespace\__loadI64($l1 + 736);
F554::run($l8, $t0, $t1, $l2);
if (((namespace\__loadI328U($l8 + 3051)))) { goto B7; }
namespace\__storeI32($l8 + 3048, $l4);
B7:
$t4 = namespace\__loadF64($l3);
$t5 = namespace\__loadF64($l3 + 8);
$t6 = namespace\__loadF64($l3 + 24);
$t7 = namespace\__loadF64($l3 + 16);
if (((((int)(($t4 != (0.0)))) | ((((int)(($t5 != (0.0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t6 != (0.0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t7 != (0.0)))) << (2 & 31)) & 0xFFFFFFFF)))) { goto B13; }
namespace\__storeI64($l3 + 24, 4604930618986332160);
namespace\__storeI64($l3 + 16, 4604930618986332160);
namespace\__storeI64($l3 + 8, 4604930618986332160);
namespace\__storeI64($l3, 4604930618986332160);
namespace\__storeI328($l8 + 2782, 0);
namespace\__storeI3216($l8 + 2780, 2);
namespace\__storeI32($l8 + 2776, $l5);
namespace\__storeI64($l8 + 2768, 4604930618986332160);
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
B13:
if (((((F1495::run(($l8 + 760) & 0xFFFFFFFF)) & 1) === 0))) { goto B41; }
namespace\__storeI64($l8 + 800, -4647714812233515008);
namespace\__storeI64($l8 + 792, -4647714812233515008);
namespace\__storeI64($l8 + 816, 0);
namespace\__storeI64($l8 + 808, 0);
namespace\__storeF64($l8 + 784, $l6);
namespace\__storeF64($l8 + 776, $l6);
namespace\__storeF64($l8 + 768, $l6);
namespace\__storeF64($l8 + 760, $l6);
B41:
if (((($l7 & 1) === 0))) { goto B54; }
namespace\__storeI328($l8 + 3062, 1);
B54:
$l6 = (namespace\__loadF64($l8 + 2848));
$l3 = (F134::run(($l1 + 472) & 0xFFFFFFFF, $l8));
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeI32($l0, $l3);
$__bloodpdfEngineG0 = ($l8 + 3152) & 0xFFFFFFFF;
}
}
