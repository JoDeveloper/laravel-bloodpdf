<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F370 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l2 = (namespace\__loadI64($l0));
$l3 = (namespace\__loadI32($l0 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 < 8))) { goto B8; }
$l4 = (namespace\f74($l1, 1, 445888933));
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 8, $l3);
$l5 = (($l2 >> 8) & 72057594037927935);
namespace\__storeI64($l0, $l5);
namespace\__storeI648($l4, $l2);
$l2 = $l5;
continue 1;
}
B8:
}
}
