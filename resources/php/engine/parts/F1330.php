<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1330 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if ((($l1 < 127))) { goto B6; }
if ((((($l1 + 4294967136) & 0xFFFFFFFF) < 96))) { goto B6; }
$l2 = 0;
if ((($l1 >= 65536))) { goto B5; }
$l2 = 0;
$l3 = 1249604;
$l1 = $l1 & 65535;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 32))) { goto B5; }
if ((((namespace\__loadI3216U($l3)) !== $l1))) { goto B22; }
$l2 = ($l4 << (8 & 63)) | 32769;
goto B5;
B22:
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B6:
$l2 = ((($l1 << (8 & 31)) & 0xFFFFFFFF) | 1);
B5:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, $l2);
}
}
