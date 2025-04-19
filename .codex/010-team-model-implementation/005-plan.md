 # Plan: Team Model Enhancement Implementation

 ## 1. Overview
 This document breaks down the [PRD](../005-prd-enhance-team-model-guide.md) into actionable tasks.

 ## 2. Model & Database
 - [ ] Create `Team` model (app/Models/Team.php)
 - [ ] Update `teams` migration to include:
   - `parent_id` (nullable, foreign key)
   - `is_active` (boolean, default `true`)
   - `allow_subteams` (boolean, default `true`)
 - [ ] Create `team_invitations` table migration
 - [ ] Create `TeamInvitation` model (app/Models/TeamInvitation.php)
 - [ ] Create `TeamUser` pivot model (app/Models/TeamUser.php)

 ## 3. Factories & Seeders
 - [ ] Create `TeamFactory` (database/factories/TeamFactory.php)
 - [ ] Create `TeamUserFactory` (database/factories/TeamUserFactory.php)
 - [ ] Create `TeamSeeder` (database/seeders/TeamSeeder.php)
 - [ ] Create `TeamUserSeeder` (database/seeders/TeamUserSeeder.php)

 ## 4. Relationships & Business Logic
 - [ ] Implement relationships in `Team`:
   - `parent()`, `children()`, `ancestors()`, `descendants()`
   - `members()` via `team_users` pivot
 - [ ] Add helper methods:
   - `addMember()`, `removeMember()`, `hasMember()`, `hasMemberInHierarchy()`
   - `allowsSubteams()`, `isRootLevel()`, `createSubteam()`
 - [ ] Implement invitation logic in `TeamInvitation`:
   - `generateToken()`, `hasExpired()`, `accept()`

 ## 5. Authorization & Policies
 - [ ] Create `TeamPolicy` (app/Policies/TeamPolicy.php)
 - [ ] Register policy in `AuthServiceProvider`
 - [ ] Define rules for:
   - `view`, `createSubteam`, `manageMembers`, `delete`

 ## 6. Controllers & Routes
 - [ ] Create `TeamController` with CRUD endpoints
 - [ ] Create `TeamInvitationController` for invite flow
 - [ ] Add routes in `routes/web.php` (and/or `api.php`)

 ## 7. Validation & Requests
 - [ ] Create Form Request classes:
   - `StoreTeamRequest`, `UpdateTeamRequest`
   - `StoreInvitationRequest`

 ## 8. Tests
 - [ ] Unit tests for models and policies
 - [ ] Feature tests for:
   - Team creation (default parent, root-level restriction)
   - Invitation creation (missing team_id, allow_subteams)
   - Invitation acceptance (expired token)

 ## 9. Frontend Integration
 - [ ] Build team management UI in two stacks:
   - [ ] Volt SFC with Folio routing
   - [ ] InertiaJS with React
 - [ ] Invitation UI with mandatory team selector and toggle for subteams (both stacks)

 ## 10. Documentation
 - [ ] Update docs/guides with new implementation details
 - [ ] Ensure code examples and diagrams match implementation