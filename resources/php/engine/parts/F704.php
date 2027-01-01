<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F704 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l1 + 4294967280) & 0xFFFFFFFF;
$l4 = ($l0 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((((int)(($l2 === 0))) === 0))) { goto B10; }
$l1 = 0;
goto B7;
B10:
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$l1 = $l6;
if ((((namespace\__loadI32($l5)) !== $l3))) { continue 1; }
break;
}
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l6)));
$l1 = 1;
B7:
namespace\__storeI328($l0, $l1);
}
}
