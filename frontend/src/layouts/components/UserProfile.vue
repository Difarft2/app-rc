<script setup>
import avatar1 from '@images/avatars/avatar-1.png'
import Cookies from 'js-cookie'
import { useLogout } from '@/services/logout'

const userDataRaw = Cookies.get('user_data')
let userData = null

try {
  userData = userDataRaw ? JSON.parse(userDataRaw) : null
} catch (e) {
  console.error('Gagal parse user_data dari cookie:', e)
}

const { logout } = useLogout()
</script>

<template>
  <VBadge
    dot
    location="bottom right"
    offset-x="3"
    offset-y="3"
    bordered
  >
    <VAvatar
      class="cursor-pointer"
      color="primary"
      variant="tonal"
    >
      <VImg :src="avatar1" />

      <!-- SECTION Menu -->
      <VMenu
        activator="parent"
        width="230"
        location="bottom end"
        offset="14px"
      >
        <VList>
          <!-- User Avatar & Name -->
          <VListItem>
            <template #prepend>
              <VListItemAction start>
                <VBadge
                  dot
                  location="bottom right"
                  offset-x="3"
                  offset-y="3"
                >
                  <VAvatar
                    color="primary"
                    variant="tonal"
                  >
                    <VImg :src="avatar1" />
                  </VAvatar>
                </VBadge>
              </VListItemAction>
            </template>

            <VListItemTitle class="font-weight-semibold">
              {{ userData?.username || 'John Doe' }}
            </VListItemTitle>
            <VListItemSubtitle>{{ userData?.role || 'User' }}</VListItemSubtitle>
          </VListItem>
          <VDivider class="my-2" />

          <!-- Profile -->
          <VListItem to="/account-settings">
            <template #prepend>
              <VIcon
                class="me-2"
                icon="ri-user-line"
                size="22"
              />
            </template>

            <VListItemTitle>Profile</VListItemTitle>
          </VListItem> 

          <!-- Divider -->
          <VDivider class="my-2" />

          <!-- Logout -->
          <VListItem @click="logout">
            <template #prepend>
              <VIcon
                class="me-2"
                icon="ri-logout-box-r-line"
                size="22"
              />
            </template>

            <VListItemTitle>Logout</VListItemTitle>
          </VListItem>
        </VList>
      </VMenu>
      <!-- !SECTION -->
    </VAvatar>
  </VBadge>
</template>
