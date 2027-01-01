<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F935 {
public static function run($l0, $l1) {
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if ((((2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B1; }
$t1 = ($l1 & 0xFFFFFFFF);
if ($t1 === 0) { goto B7; } elseif ($t1 === 1) { goto B6; } elseif ($t1 === 2) { goto B5; } else { goto B7; }
B7:
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
return;
B6:
namespace\__storeI64($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 1);
namespace\__storeI64($l0, 0);
return;
B5:
namespace\__storeI64($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 2);
namespace\__storeI64($l0 + 8, 1);
namespace\__storeI64($l0, 0);
return;
B1:
namespace\__storeI64($l0 + 24, 3);
namespace\__storeI64($l0 + 16, 2);
namespace\__storeI64($l0 + 8, 1);
namespace\__storeI64($l0, 0);
}
}
