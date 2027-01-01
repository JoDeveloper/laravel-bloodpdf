<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F708 {
public static function run($l0, $l1) {
$l2 = (namespace\__loadI32($l0 + 40));
$l3 = (namespace\__loadI64($l0 + 48));
$l4 = (namespace\__loadI6432U($l0 + 712));
if ((((namespace\__loadI3216U($l0 + 770)) === 0))) { goto B9; }
$l1 = namespace\__add64(($l1 << (2 & 63)), $l4);
if ((!namespace\__ltu64($l3, ((\is_int($v64 = $l1 + 4) ? $v64 : namespace\__add64($l1, 4)))))) { goto B8; }
goto B7;
B9:
$l1 = namespace\__add64(($l1 << (1 & 63)), $l4);
if ((namespace\__ltu64($l3, ((\is_int($v64 = $l1 + 2) ? $v64 : namespace\__add64($l1, 2)))))) { goto B7; }
$s0 = (((namespace\f257($l2, $l3, $l1)) & 65535) << (1 & 31)) & 0xFFFFFFFF;
return $s0;
B8:
$s0 = (F256::run($l2, $l3, $l1));
return $s0;
B7:
return 0;
}
}
