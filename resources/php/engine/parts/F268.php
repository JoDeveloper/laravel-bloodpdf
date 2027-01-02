<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F268 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l0 = ($l0 + 1610) & 0xFFFFFFFF;
$l2 = $l2 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B4; }
namespace\__storeI328($l0, $l2);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 1624) & 0xFFFFFFFF;
continue 1;
}
B4:
}
}
