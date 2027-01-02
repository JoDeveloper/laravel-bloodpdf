<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F931 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if (((((int)(($l2 === 0))) === 0))) { goto B7; }
namespace\__storeI3216($l0, 257);
$l3 = 255;
goto B6;
B7:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l4 = ($l1 + 75) & 0xFFFFFFFF;
$l3 = (namespace\__loadI328U($l1 + 35));
$l1 = (int)(($l3 === 255));
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B20; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l6 = (namespace\__loadI328U($l4));
$l5 = ((int)(($l6 === $l3))) & $l5;
$l1 = ((int)(($l6 === 255))) & $l1;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
continue 1;
}
B20:
namespace\__storeI328($l0 + 1, $l5 & 1);
namespace\__storeI328($l0, $l1 & 1);
B6:
namespace\__storeI328($l0 + 2, $l3);
}
}
