<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1053 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1996::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = (F1674::run((namespace\__loadF64($l2 + 8)) * (255.0)));
$l4 = (F1674::run((namespace\__loadF64($l2 + 16)) * (255.0)));
$l5 = (F1674::run((namespace\__loadF64($l2 + 24)) * (255.0)));
namespace\__storeI328($l0 + 3, (F1674::run((namespace\__loadF64($l1 + 24)) * (255.0))));
namespace\__storeI328($l0 + 2, $l5);
namespace\__storeI328($l0 + 1, $l4);
namespace\__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
