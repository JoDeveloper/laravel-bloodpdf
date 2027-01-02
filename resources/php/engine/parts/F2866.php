<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2866 {
public static function run($l0, $l1, $l2) {
if (((($l0 & 0xFFFFFFFF)) & 1)) { goto B1; }
$l2 = (F2867::run($l1, $l2));
goto B0;
B1:
$l2 = (F2868::run($l1, $l2));
B0:
return (((((\is_int($v64 = $l0 + 1) ? $v64 : namespace\__add64($l0, 1))) & 2) === 0)) ? $l2 : (-$l2);
}
}
