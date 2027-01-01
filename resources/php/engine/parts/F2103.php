<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2103 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadF64($l4 + 16)) <= (0.0)))) { goto B4; }
if ((((namespace\__loadF64($l4 + 24)) <= (0.0)))) { goto B4; }
if (((((namespace\__loadI328U($l5 + 3)) & 255) === 0))) { goto B4; }
if ((((namespace\__loadI64($l2 + 8)) !== 0))) { goto B14; }
namespace\f98($l2, 1093816, 32);
F2106::run($l2, $l6 * (4.166666667249075E-8));
namespace\f98($l2, 1094045, 4);
B14:
if ((((namespace\__loadI328U($l1 + 272)) !== 1))) { goto B22; }
F1119::run($l3, $l2);
namespace\f98($l2, 1094917, 14);
B22:
namespace\__fill($__bloodpdfEngineM, $l7, 0, 64);
namespace\__storeI64($l7 + 40, -4647714812233515008);
namespace\__storeI64($l7 + 32, -4647714812233515008);
F1432::run($l0, $l1, $l2, $l3, $l4, $l7, $l5, $l6);
if ((((namespace\__loadI328U($l1 + 272)) !== 1))) { goto B4; }
namespace\f98($l2, 1094912, 4);
B4:
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
