<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2062 {
public static function run($l0) {
$l1 = 0;
$l1 = $l0 & 255;
$t0 = F1789::run($l0);
return ((int)((__s32((($l0 << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) | (((int)(($l1 === 95))) | (((int)(($l1 === 45))) | $t0));
}
}
