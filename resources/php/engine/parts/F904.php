<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F904 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = $l1 & 255;
if ((($l3 === 0))) { goto B6; }
if ((($l3 !== 255))) { goto B10; }
namespace\f99($l0, 49);
goto B5;
B10:
namespace\__storeI3216($l2 + 10, 11824);
$l1 = namespace\__divu((((namespace\__mul32(($l1 & 255), 10000)) + 127) & 0xFFFFFFFF), 255);
namespace\__storeI328($l2 + 12, ((namespace\__divu($l1, 1000)) + 48) & 0xFFFFFFFF);
$l3 = namespace\__divu($l1, 10);
$l4 = namespace\__remu($l3, 10);
namespace\__storeI328($l2 + 14, $l4 | 48);
$l3 = ((namespace\__mul32($l3, 4294967286)) + $l1) & 0xFFFFFFFF;
namespace\__storeI328($l2 + 15, $l3 | 48);
$l1 = namespace\__remu(((namespace\__divu($l1, 100)) & 255), 10);
namespace\__storeI328($l2 + 13, $l1 | 48);
namespace\f213($l0, ($l2 + 10) & 0xFFFFFFFF, ($l3 & 65535) ? 6 : (($l4) ? 5 : (($l1) ? 4 : 3)));
goto B5;
B6:
namespace\f99($l0, 48);
B5:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
