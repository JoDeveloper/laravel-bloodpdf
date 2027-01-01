<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2071 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (((((int)(($l1 === 0))) === 0))) { goto B4; }
namespace\f99($l0, 48);
return;
B4:
$l2 = namespace\__divs64($l1, 10);
$l3 = (\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1));
if (((((\is_int($v64 = $l2 * -10) ? $v64 : namespace\__mul64($l2, -10))) !== $l3))) { goto B10; }
F1628::run($l0, $l2);
return;
B10:
if ((($l1 > -1))) { goto B20; }
if ((($l1 !== (PHP_INT_MIN)))) { goto B19; }
namespace\f45(1836400111, 35);
namespace\__trap();
B20:
$l2 = namespace\__divu64($l1, 10000);
$l1 = namespace\__add64(((\is_int($v64 = $l2 * 4294957296) ? $v64 : namespace\__mul64($l2, 4294957296))), $l1);
goto B18;
B19:
namespace\f99($l0, 45);
$l2 = namespace\__divu64($l3, 10000);
$l1 = namespace\__sub64(((\is_int($v64 = $l2 * 4294957296) ? $v64 : namespace\__mul64($l2, 4294957296))), $l1);
B18:
F719::run($l0, $l2);
namespace\f99($l0, 46);
$l4 = ($l1 & 0xFFFFFFFF);
$l5 = namespace\__divu($l4, 10);
F710::run($l0, ((((((namespace\__remu((namespace\__divu($l4, 100)), 10)) << (8 & 31)) & 0xFFFFFFFF) | (namespace\__divu($l4, 1000))) | (((namespace\__remu($l5, 10)) << (16 & 31)) & 0xFFFFFFFF)) | (((((namespace\__mul32($l5, 4294967286)) + $l4) & 0xFFFFFFFF) << (24 & 31)) & 0xFFFFFFFF)) | 808464432);
}
}
