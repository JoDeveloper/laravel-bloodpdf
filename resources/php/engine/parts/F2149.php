<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2149 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadF64($l4 + 16)) <= (0.0)))) { goto B4; }
if ((((namespace\__loadF64($l4 + 24)) <= (0.0)))) { goto B4; }
if (((((namespace\__loadI328U($l5 + 3)) & 255) === 0))) { goto B4; }
if ((((namespace\__loadI64($l2 + 8)) !== 0))) { goto B14; }
namespace\f94($l2, 1094757, 32);
F405::run($l2, $l6 * (4.166666667249075E-8));
namespace\f94($l2, 1094986, 4);
B14:
if ((((namespace\__loadI328U($l1 + 272)) !== 1))) { goto B22; }
F407::run($l3, $l2);
namespace\f94($l2, 1095858, 14);
B22:
namespace\__fill($__bloodpdfEngineM, $l7, 0, 64);
namespace\__storeI64($l7 + 40, -4647714812233515008);
namespace\__storeI64($l7 + 32, -4647714812233515008);
F1507::run($l0, $l1, $l2, $l3, $l4, $l7, $l5, $l6);
if ((((namespace\__loadI328U($l1 + 272)) !== 1))) { goto B4; }
namespace\f94($l2, 1095853, 4);
B4:
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
