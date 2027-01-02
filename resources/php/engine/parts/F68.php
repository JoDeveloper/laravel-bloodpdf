<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F68 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = (namespace\__loadI64($l0 + 32));
$l2 = 14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l2 + -14) ? $v64 : namespace\__add64($l2, -14))), $l1))) { goto B6; }
if ((($l2 === 4294967295))) { goto B5; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B6:
$s0 = ($l2 & 0xFFFFFFFF);
return $s0;
B5:
namespace\f45(671023643, 11);
namespace\__trap();
}
}
