<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F907 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = $l1 & 255;
if ((($l3 === 0))) { goto B5; }
if ((($l3 !== 255))) { goto B9; }
namespace\f99($l0, 49);
goto B4;
B9:
namespace\__storeI3216($l2 + 11, 11824);
$l1 = namespace\__divu((((namespace\__mul32(($l1 & 255), 1000)) + 127) & 0xFFFFFFFF), 255);
namespace\__storeI328($l2 + 13, ((namespace\__divu($l1, 100)) + 48) & 0xFFFFFFFF);
$l3 = namespace\__divu($l1, 10);
$l1 = ((namespace\__mul32($l3, 4294967286)) + $l1) & 0xFFFFFFFF;
namespace\__storeI328($l2 + 15, $l1 | 48);
$l3 = namespace\__remu(($l3 & 255), 10);
namespace\__storeI328($l2 + 14, $l3 | 48);
namespace\f213($l0, ($l2 + 11) & 0xFFFFFFFF, ($l1 & 65535) ? 5 : (($l3) ? 4 : 3));
goto B4;
B5:
namespace\f99($l0, 48);
B4:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
