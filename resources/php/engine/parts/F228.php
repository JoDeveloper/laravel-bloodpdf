<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F228 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI328U($l1)) === 3))) { goto B6; }
namespace\__storeI328($l0, 0);
goto B5;
B6:
$l3 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l2 + 24, $l3);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1 + 8)));
if ((($l3 > 0))) { goto B21; }
if ((($l3 !== -5764607523034234880))) { goto B20; }
B21:
namespace\f115(($l2 + 8) & 0xFFFFFFFF);
B20:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 24)));
B5:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
