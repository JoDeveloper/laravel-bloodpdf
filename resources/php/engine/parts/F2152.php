<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2152 {
public static function run($l0) {
$l1 = namespace\__divu($l0, 10000);
$l2 = (((((namespace\__mul32($l1, 4294957296)) + $l0) & 0xFFFFFFFF)) << (32 & 63)) | $l1;
$l2 = namespace\__add64((namespace\__mul64(((namespace\__shru64(((\is_int($v64 = $l2 * 5243) ? $v64 : namespace\__mul64($l2, 5243))), 19)) & 545460846719), -6553599)), ($l2 << (16 & 63)));
return namespace\__add64((namespace\__mul64(((namespace\__shru64(((\is_int($v64 = $l2 * 103) ? $v64 : namespace\__mul64($l2, 103))), 10)) & 4222189076152335), -2559)), ($l2 << (8 & 63)));
}
}
