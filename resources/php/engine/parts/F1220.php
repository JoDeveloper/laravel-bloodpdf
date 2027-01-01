<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1220 {
public static function run($l0) {
$l1 = (namespace\__loadI64($l0 + 8));
if (((((int)(($l1 === 0))) === 0))) { goto B1; }
$s0 = 1;
return $s0;
B1:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
namespace\__storeI64($l0 + 8, $l1);
return (namespace\__loadI6432U((((namespace\__loadI32($l0)) + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63);
}
}
