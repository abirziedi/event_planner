<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Point d'entrée pour initier un paiement PayPal (simulation actuelle)
     *
     * @param Request $request
     * @param Event   $event
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function paypal(Request $request, Event $event)
    {
        // 1. Vérifier que l'utilisateur est connecté
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Veuillez vous connecter pour payer.'], 401);
            }
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour payer.');
        }

        $user = Auth::user();

        // 2. Vérifications de l'événement
        if (!$event->is_active) {
            return $this->errorResponse($request, 'Événement actuellement indisponible.', 403);
        }

        if (!$event->hasAvailablePlaces()) {
            return $this->errorResponse($request, 'Désolé, il n\'y a plus de places disponibles pour cet événement.', 400);
        }

        // 3. Vérifier si l'utilisateur est déjà inscrit
        if ($event->isUserRegistered($user->id)) {
            return $this->errorResponse($request, 'Vous êtes déjà inscrit à cet événement.', 409);
        }

        try {
            // 4. Créer l'inscription avec statut en attente
            $registration = Registration::create([
                'user_id'          => $user->id,
                'event_id'         => $event->id,
                'payment_method'   => 'paypal',
                'is_paid'          => false,           // ou payment_status = 'pending'
                'payment_reference' => null,           // sera rempli après paiement réel
            ]);

            // 5. TODO : Intégration réelle PayPal
            //    - Créer une commande PayPal via PayPal SDK / API
            //    - Récupérer l'URL d'approbation
            //    - Rediriger l'utilisateur vers cette URL
            //
            // Exemple futur :
            // $paypalOrder = $this->createPayPalOrder($event, $registration);
            // return redirect($paypalOrder->approveUrl);

            // Pour l'instant : simulation (succès immédiat)
            // On peut marquer comme payé directement pour tester
            // $registration->update(['is_paid' => true, 'paid_at' => now()]);

            $successMessage = "Inscription créée avec succès. Paiement PayPal simulé.";

            if ($request->expectsJson()) {
                return response()->json([
                    'message'           => $successMessage,
                    'registration_id'   => $registration->id,
                    'is_paid'           => $registration->is_paid,
                    'available_places'  => $event->available_places,
                ]);
            }

            return redirect()
                ->route('events.show', $event)
                ->with('success', $successMessage . " Intégrez l'API PayPal pour finaliser le paiement réel.");

        } catch (\Exception $e) {
            Log::error("Erreur lors de la création du paiement PayPal", [
                'event_id' => $event->id,
                'user_id'  => $user->id,
                'error'    => $e->getMessage()
            ]);

            return $this->errorResponse($request, 'Une erreur est survenue lors de la préparation du paiement.', 500);
        }
    }

    /**
     * Helper pour retourner une réponse d'erreur cohérente (web ou JSON)
     */
    private function errorResponse(Request $request, string $message, int $status = 400)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->withErrors(['error' => $message]);
    }

    /**
     * Point d'entrée futur pour webhook PayPal (à implémenter)
     * Sera appelé par PayPal quand le paiement est validé/capturé
     */
    public function paypalWebhook(Request $request)
    {
        // TODO : Vérifier la signature PayPal
        // TODO : Récupérer l'événement (PAYMENT.CAPTURE.COMPLETED par exemple)
        // TODO : Mettre à jour la registration correspondante (is_paid = true, paid_at = now())
        // TODO : Loguer et répondre 200 OK à PayPal

        return response()->json(['status' => 'received'], 200);
    }
}