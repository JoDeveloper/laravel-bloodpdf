<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2906 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((($l0 === 0))) { goto B4; }
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI32($l1 + 8, $l0 & 4294967294);
namespace\__storeI64($l1 + 16, ($l0 & 1));
F53::run(($l1 + 8) & 0xFFFFFFFF, 21);
B4:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
