<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F165 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l1 = (namespace\__loadI64($l0 + 8));
if ((($l1 === 0))) { goto B4; }
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B3; }
$l2 = (namespace\__loadI32($l0));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B14; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
namespace\f64($l2);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
}
B14:
namespace\__storeI64($l0 + 8, 0);
B4:
return;
B3:
namespace\__zero24($l0);
}
}
