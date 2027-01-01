<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1015 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1)));
F1016::run(($l2 + 8) & 0xFFFFFFFF);
$t3 = namespace\__loadI32($l0 + 4296);
$t4 = namespace\__loadI64($l0 + 4304);
$t5 = namespace\__loadI64($l0 + 4312);
F302::run($t3, $t4, $t5);
namespace\__storeI64($l0 + 4312, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 4304, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 4296, (namespace\__loadI64($l2 + 8)));
namespace\__storeI32($l0 + 4628, (namespace\__loadI32($l1 + 68)));
namespace\__storeI64($l0 + 4632, (namespace\__loadI64($l1 + 72)));
namespace\__storeI32($l0 + 4660, (namespace\__loadI32($l1 + 64)));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
