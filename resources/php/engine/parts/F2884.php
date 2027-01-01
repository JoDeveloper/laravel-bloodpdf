<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2884 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 === 0))) { goto B4; }
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l3 + 24, $l2);
namespace\__storeI64($l3 + 16, $l1);
namespace\__storeI32($l3 + 8, $l0);
F53::run(($l3 + 8) & 0xFFFFFFFF, 24);
B4:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
