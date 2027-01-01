<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F383 {
public static function run($l0, $l1) {
$t0 = F63::run($l0, $l1);
return (int)((($t0 >= 0x80000000 ? $t0 - 0x100000000 : $t0) > __s32(4294967295)));
}
}
