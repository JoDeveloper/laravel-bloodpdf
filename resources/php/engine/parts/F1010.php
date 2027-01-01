<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1010 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1)));
F1011::run(($l2 + 8) & 0xFFFFFFFF);
$t3 = namespace\__loadI32($l0 + 3272);
$t4 = namespace\__loadI64($l0 + 3280);
$t5 = namespace\__loadI64($l0 + 3288);
F321::run($t3, $t4, $t5);
namespace\__storeI64($l0 + 3288, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 3280, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 3272, (namespace\__loadI64($l2 + 8)));
namespace\__storeI32($l0 + 3596, (namespace\__loadI32($l1 + 68)));
namespace\__storeI64($l0 + 3600, (namespace\__loadI64($l1 + 72)));
namespace\__storeI32($l0 + 3628, (namespace\__loadI32($l1 + 64)));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
