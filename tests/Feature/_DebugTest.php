<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;
class _DebugTest extends TestCase { use BuildsPosFixtures, RefreshDatabase;
 public function test_x(): void { $this->withoutExceptionHandling(); $this->seedSecurity(); $a=$this->userWithRole('super_admin'); $this->actingAs($a);
  foreach (['/ar/city','/ar/products/barcodes/print'] as $u) { try { $this->get($u); } catch (\Throwable $e) { fwrite(STDERR, "$u: ".get_class($e).': '.substr($e->getMessage(),0,300)."\n"); } }
  try { $r=$this->delete(route('security.users.destroy', $a->id)); fwrite(STDERR, "del: ".$r->getStatusCode().' err='.json_encode(session('error')).' ok='.json_encode(session('success'))."\n"); } catch (\Throwable $e) { fwrite(STDERR, 'del: '.$e->getMessage()."\n"); }
  $this->assertTrue(true);} }
